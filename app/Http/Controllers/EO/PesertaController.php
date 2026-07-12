<?php

namespace App\Http\Controllers\EO;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\PesertaEvent;
use App\Services\KategoriLombaNormalizer;
use App\Services\PesertaFileReader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PesertaController extends Controller
{
    public function index(Request $request): View
    {
        $events = Event::with(['kategoriLomba', 'peserta'])
            ->orderBy('nama_event')
            ->get();

        return view('eo.peserta.index', compact('events'));
    }

    public function showUpload(Event $event): View
    {
        $event->load('kategoriLomba');

        return view('eo.peserta.upload', compact('event'));
    }

    public function downloadTemplate(Event $event): StreamedResponse
    {
        $event->load('kategoriLomba');
        $sampleKategori = $event->kategoriLomba->first()?->nama_kategori ?? '5K';
        $filename = 'template-peserta-' . str($event->nama_event)->slug() . '.csv';

        return response()->streamDownload(function () use ($sampleKategori) {
            $out = fopen('php://output', 'w');
            fputcsv($out, [
                'id_pendaftaran',
                'nama_peserta',
                'gender',
                'usia',
                'kategori',
                'ukuran_jersey',
                'waktu_daftar',
                'nominal_pembayaran',
            ]);
            fputcsv($out, [
                'REG-001',
                'Contoh Nama',
                'L',
                '25',
                $sampleKategori,
                'M',
                now()->format('Y-m-d H:i:s'),
                '150000',
            ]);
            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function uploadCsv(Request $request, Event $event): RedirectResponse
    {
        $request->validate([
            'csv_file' => ['required', 'file', 'mimes:csv,txt,xlsx,xls', 'max:5120'],
        ], [
            'csv_file.mimes' => 'Format file harus CSV atau Excel (.xlsx).',
        ]);

        $event->load('kategoriLomba');

        if ($event->kategoriLomba->isEmpty()) {
            return back()->with('error', 'Event ini belum memiliki kategori lomba. Client harus mendefinisikan kategori lomba terlebih dahulu.');
        }

        $file = $request->file('csv_file');
        $extension = strtolower($file->getClientOriginalExtension() ?: $file->extension());

        try {
            [$header, $rows] = PesertaFileReader::read($file->getRealPath(), $extension);
        } catch (RuntimeException $e) {
            return back()
                ->with('error', $e->getMessage())
                ->with('import_errors', [$e->getMessage()]);
        }

        $requiredHeaders = ['nama_peserta', 'kategori'];
        $missing = array_diff($requiredHeaders, $header);
        if ($missing !== []) {
            return back()
                ->with('error', 'Header file tidak sesuai. Unduh template standar lalu isi ulang.')
                ->with('import_errors', ['Kolom wajib hilang: ' . implode(', ', $missing)]);
        }

        $imported = 0;
        $errors = [];
        $preview = [];
        $rowNumber = 1;

        foreach ($rows as $row) {
            $rowNumber++;

            if (count($row) < count($header)) {
                $row = array_pad($row, count($header), '');
            }

            if (count($row) !== count($header)) {
                $errors[] = "Baris {$rowNumber}: jumlah kolom tidak sesuai header.";
                continue;
            }

            $data = array_combine($header, $row);

            if (! isset($data['nama_peserta']) || trim($data['nama_peserta']) === '') {
                $errors[] = "Baris {$rowNumber}: nama_peserta kosong, dilewati.";
                continue;
            }

            $rawKategori = trim($data['kategori'] ?? '');
            if ($rawKategori === '') {
                $errors[] = "Baris {$rowNumber}: kategori lomba wajib diisi.";
                continue;
            }

            $resolved = KategoriLombaNormalizer::resolve($rawKategori, $event->kategoriLomba);
            if ($resolved === null) {
                $allowed = $event->kategoriLomba->pluck('nama_kategori')->join(', ');
                $errors[] = "Baris {$rowNumber}: kategori \"{$rawKategori}\" tidak valid. Gunakan: {$allowed}.";
                continue;
            }

            $terdaftar = $event->peserta()->where('id_kategori_lomba', $resolved->id)->count();
            if ($terdaftar >= $resolved->kuota) {
                $errors[] = "Baris {$rowNumber}: kuota kategori {$resolved->nama_kategori} sudah penuh ({$resolved->kuota}).";
                continue;
            }

            $gender = strtoupper(trim($data['gender'] ?? ''));
            if (! in_array($gender, ['L', 'P'], true)) {
                $errors[] = "Baris {$rowNumber}: gender harus L atau P.";
                continue;
            }

            $usiaRaw = trim($data['usia'] ?? '');
            if ($usiaRaw === '' || ! is_numeric($usiaRaw)) {
                $errors[] = "Baris {$rowNumber}: usia wajib berupa angka.";
                continue;
            }

            $nominalRaw = trim($data['nominal_pembayaran'] ?? '');
            if ($nominalRaw !== '' && ! is_numeric($nominalRaw)) {
                $errors[] = "Baris {$rowNumber}: nominal_pembayaran harus berupa angka.";
                continue;
            }

            $nominal = $nominalRaw !== '' ? (int) $nominalRaw : 0;
            if ($nominal < 0) {
                $errors[] = "Baris {$rowNumber}: nominal_pembayaran tidak boleh negatif.";
                continue;
            }

            PesertaEvent::create([
                'id_event'           => $event->id,
                'id_kategori_lomba'  => $resolved->id,
                'id_pendaftaran'     => trim($data['id_pendaftaran'] ?? ''),
                'nama_peserta'       => trim($data['nama_peserta']),
                'gender'             => $gender,
                'usia'               => (int) $usiaRaw,
                'kategori'           => $resolved->nama_kategori,
                'ukuran_jersey'      => trim($data['ukuran_jersey'] ?? ''),
                'waktu_daftar'       => ! empty($data['waktu_daftar']) ? $data['waktu_daftar'] : now(),
                'nominal_pembayaran' => $nominal,
            ]);

            $preview[$resolved->nama_kategori] = ($preview[$resolved->nama_kategori] ?? 0) + 1;
            $imported++;
        }

        if ($imported === 0 && ! empty($errors)) {
            $shown = array_slice($errors, 0, 10);
            if (count($errors) > 10) {
                $shown[] = '...dan ' . (count($errors) - 10) . ' error lainnya.';
            }

            return back()
                ->with('error', 'Import gagal. Tidak ada data yang diimpor. Unduh template standar lalu coba lagi.')
                ->with('import_errors', $shown);
        }

        $message = "{$imported} data peserta berhasil diimpor.";
        if (! empty($preview)) {
            $breakdown = collect($preview)->map(fn ($c, $k) => "{$k}: {$c}")->join(', ');
            $message .= " ({$breakdown})";
        }
        if (! empty($errors)) {
            $message .= ' ' . count($errors) . ' baris dilewati.';
        }

        $shown = array_slice($errors, 0, 10);
        if (count($errors) > 10) {
            $shown[] = '...dan ' . (count($errors) - 10) . ' error lainnya.';
        }

        return redirect()->route('eo.events.show', $event)
            ->with('success', $message)
            ->with('import_errors', $shown);
    }

    public function showPeserta(Event $event, Request $request): View
    {
        $event->load('kategoriLomba');

        $query = $event->peserta()->with('kategoriLomba');

        if ($request->filled('kategori')) {
            $query->where('id_kategori_lomba', $request->kategori);
        }

        $peserta = $query->orderBy('nama_peserta')->paginate(20)->withQueryString();

        return view('eo.peserta.list', compact('event', 'peserta'));
    }
}
