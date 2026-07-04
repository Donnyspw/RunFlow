<?php

namespace App\Http\Controllers\EO;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\PesertaEvent;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PesertaController extends Controller
{
    public function index(): View
    {
        $events = Event::orderBy('nama_event')->get();

        return view('eo.peserta.index', compact('events'));
    }

    public function showUpload(Event $event): View
    {
        return view('eo.peserta.upload', compact('event'));
    }

    public function uploadCsv(Request $request, Event $event): RedirectResponse
    {
        $request->validate([
            'csv_file' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
        ]);

        $file   = $request->file('csv_file');
        $handle = fopen($file->getRealPath(), 'r');

        $header  = null;
        $imported = 0;
        $errors  = [];

        while (($row = fgetcsv($handle, 1000, ',')) !== false) {
            if ($header === null) {
                $header = array_map('trim', $row);
                continue;
            }

            $data = array_combine($header, $row);

            if (!isset($data['nama_peserta']) || empty(trim($data['nama_peserta']))) {
                $errors[] = "Baris $imported: nama_peserta kosong, dilewati.";
                continue;
            }

            $gender = strtoupper(trim($data['gender'] ?? ''));
            if (!in_array($gender, ['L', 'P'])) {
                $gender = 'L';
            }

            PesertaEvent::create([
                'id_event'       => $event->id,
                'id_pendaftaran' => trim($data['id_pendaftaran'] ?? ''),
                'nama_peserta'   => trim($data['nama_peserta']),
                'gender'         => $gender,
                'usia'           => is_numeric($data['usia'] ?? '') ? (int) $data['usia'] : null,
                'kategori'       => trim($data['kategori'] ?? ''),
                'ukuran_jersey'  => trim($data['ukuran_jersey'] ?? ''),
                'waktu_daftar'   => !empty($data['waktu_daftar']) ? $data['waktu_daftar'] : null,
            ]);

            $imported++;
        }

        fclose($handle);

        $message = "$imported data peserta berhasil diimpor.";
        if (!empty($errors)) {
            $message .= ' ' . count($errors) . ' baris dilewati.';
        }

        return redirect()->route('eo.data-peserta')
            ->with('success', $message);
    }
}
