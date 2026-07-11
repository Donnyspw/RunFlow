<?php

namespace App\Http\Controllers\EO;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\PesertaEvent;
use App\Services\KategoriLombaNormalizer;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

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

    public function uploadCsv(Request $request, Event $event): RedirectResponse
    {
        $request->validate([
            'csv_file' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
        ]);

        $event->load('kategoriLomba');

        if ($event->kategoriLomba->isEmpty()) {
            return back()->with('error', 'Event ini belum memiliki kategori lomba. Client harus mendefinisikan kategori lomba terlebih dahulu.');
        }

        $file   = $request->file('csv_file');
        $handle = fopen($file->getRealPath(), 'r');

        $header     = null;
        $rowNumber  = 1;
        $imported   = 0;
        $errors     = [];
        $preview    = [];

        while (($row = fgetcsv($handle, 1000, ',')) !== false) {
            $rowNumber++;

            if ($header === null) {
                $header = array_map('trim', $row);
                continue;
            }

            if (count($row) !== count($header)) {
                $errors[] = "Baris {$rowNumber}: jumlah kolom tidak sesuai header.";
                continue;
            }

            $data = array_combine($header, $row);

            if (! isset($data['nama_peserta']) || empty(trim($data['nama_peserta']))) {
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
                $normalized = KategoriLombaNormalizer::normalize($rawKategori);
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
            if (! in_array($gender, ['L', 'P'])) {
                $gender = 'L';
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
                'usia'               => is_numeric($data['usia'] ?? '') ? (int) $data['usia'] : null,
                'kategori'           => $resolved->nama_kategori,
                'ukuran_jersey'      => trim($data['ukuran_jersey'] ?? ''),
                'waktu_daftar'       => ! empty($data['waktu_daftar']) ? $data['waktu_daftar'] : now(),
                'nominal_pembayaran' => $nominal,
            ]);

            $preview[$resolved->nama_kategori] = ($preview[$resolved->nama_kategori] ?? 0) + 1;
            $imported++;
        }

        fclose($handle);

        if ($imported === 0 && ! empty($errors)) {
            return back()
                ->with('error', 'Import gagal. Tidak ada data yang diimpor.')
                ->with('import_errors', $errors);
        }

        $message = "{$imported} data peserta berhasil diimpor.";
        if (! empty($preview)) {
            $breakdown = collect($preview)->map(fn ($c, $k) => "{$k}: {$c}")->join(', ');
            $message .= " ({$breakdown})";
        }
        if (! empty($errors)) {
            $message .= ' ' . count($errors) . ' baris dilewati.';
        }

        return redirect()->route('eo.events.show', $event)
            ->with('success', $message)
            ->with('import_errors', $errors);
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
