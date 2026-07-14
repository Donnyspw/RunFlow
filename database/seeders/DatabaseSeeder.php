<?php

namespace Database\Seeders;

use App\Models\ClientProfile;
use App\Models\EoProfile;
use App\Models\EoReview;
use App\Models\Event;
use App\Models\EventKategoriLomba;
use App\Models\EventProgress;
use App\Models\Message;
use App\Models\PesertaEvent;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $client = User::create([
            'name'        => 'BUMN Client',
            'email'       => 'bumn.client@gmail.com',
            'password'    => Hash::make('password123'),
            'role'        => 'Client',
            'status_akun' => 'Aktif',
        ]);

        ClientProfile::create([
            'user_id'       => $client->id,
            'nama_instansi' => 'PT BUMN Indonesia',
            'no_hp'         => '081234567890',
            'alamat'        => 'Jl. Sudirman No. 1, Jakarta',
            'nama_pic'      => 'Budi Santoso',
        ]);

        $eo = User::create([
            'name'        => 'RunFlow EO',
            'email'       => 'galang@ayamsayur.id',
            'password'    => Hash::make('password123'),
            'role'        => 'EO',
            'status_akun' => 'Aktif',
        ]);

        EoProfile::create([
            'user_id'    => $eo->id,
            'nama_staff' => 'Galang Ramadhan',
            'jabatan'    => 'Event Manager',
        ]);

        $client2 = User::create([
            'name'        => 'Dinas Pemuda',
            'email'       => 'dinas.pemuda@pemprov.id',
            'password'    => Hash::make('password123'),
            'role'        => 'Client',
            'status_akun' => 'Aktif',
        ]);

        ClientProfile::create([
            'user_id'       => $client2->id,
            'nama_instansi' => 'Dinas Pemuda & Olahraga',
            'no_hp'         => '021-5678901',
            'alamat'        => 'Jl. Pemuda No. 10, Jakarta',
            'nama_pic'      => 'Siti Rahayu',
        ]);

        $event1 = Event::create([
            'id_client'      => $client->id,
            'nama_event'     => 'Jakarta Fun Run 2025',
            'kategori_event' => 'Fun Run',
            'target_peserta' => 500,
            'tanggal_event'  => now()->addMonths(1)->toDateString(),
            'status_event'   => 'In Progress',
            'ditinjau_pada'  => now()->subDays(7),
            'ditinjau_oleh'  => $eo->id,
        ]);

        $kat5K = EventKategoriLomba::create([
            'id_event'      => $event1->id,
            'nama_kategori' => '5K',
            'kuota'         => 300,
            'urutan'        => 0,
        ]);

        $kat10K = EventKategoriLomba::create([
            'id_event'      => $event1->id,
            'nama_kategori' => '10K',
            'kuota'         => 150,
            'urutan'        => 1,
        ]);

        $katFunRun = EventKategoriLomba::create([
            'id_event'      => $event1->id,
            'nama_kategori' => 'Fun Run',
            'kuota'         => 50,
            'urutan'        => 2,
        ]);

        $event2 = Event::create([
            'id_client'      => $client->id,
            'nama_event'     => 'HUT RI Marathon 2025',
            'kategori_event' => 'Marathon',
            'target_peserta' => 1000,
            'tanggal_event'  => now()->addMonths(2)->toDateString(),
            'status_event'   => 'Pending',
        ]);

        EventKategoriLomba::create(['id_event' => $event2->id, 'nama_kategori' => '21K', 'kuota' => 400, 'urutan' => 0]);
        EventKategoriLomba::create(['id_event' => $event2->id, 'nama_kategori' => '42K', 'kuota' => 600, 'urutan' => 1]);

        $event3 = Event::create([
            'id_client'      => $client2->id,
            'nama_event'     => 'Youth Run Festival',
            'kategori_event' => 'Fun Run',
            'target_peserta' => 300,
            'tanggal_event'  => now()->addMonths(3)->toDateString(),
            'status_event'   => 'Rejected',
            'alasan_penolakan' => 'Dokumen TOR belum lengkap dan target peserta kurang realistis untuk timeline yang diajukan.',
            'ditinjau_pada'    => now()->subDay(),
            'ditinjau_oleh'    => $eo->id,
        ]);

        EventKategoriLomba::create(['id_event' => $event3->id, 'nama_kategori' => '5K', 'kuota' => 200, 'urutan' => 0]);
        EventKategoriLomba::create(['id_event' => $event3->id, 'nama_kategori' => 'Fun Run', 'kuota' => 100, 'urutan' => 1]);

        $eventCompleted = Event::create([
            'id_client'      => $client->id,
            'nama_event'     => 'Corporate Charity Run',
            'kategori_event' => 'Charity Run',
            'target_peserta' => 200,
            'tanggal_event'  => now()->subDays(10)->toDateString(),
            'status_event'   => 'Completed',
            'ditinjau_pada'  => now()->subMonths(2),
            'ditinjau_oleh'  => $eo->id,
        ]);

        EventKategoriLomba::create(['id_event' => $eventCompleted->id, 'nama_kategori' => '5K', 'kuota' => 200, 'urutan' => 0]);

        EoReview::create([
            'id_event'  => $eventCompleted->id,
            'id_client' => $client->id,
            'rating'    => 5,
            'komentar'  => 'EO sangat profesional dan komunikatif sepanjang penyelenggaraan.',
        ]);

        EventProgress::create([
            'id_event'       => $event1->id,
            'nama_tahapan'   => 'Persiapan Venue',
            'status_tahapan' => 'Done',
            'catatan'        => 'Venue sudah dikonfirmasi di Monas.',
            'urutan'         => 1,
        ]);

        EventProgress::create([
            'id_event'       => $event1->id,
            'nama_tahapan'   => 'Pendaftaran Peserta',
            'status_tahapan' => 'On Progress',
            'catatan'        => 'Pendaftaran online sudah dibuka.',
            'urutan'         => 2,
        ]);

        EventProgress::create([
            'id_event'       => $event1->id,
            'nama_tahapan'   => 'Persiapan Logistik',
            'status_tahapan' => 'Pending',
            'catatan'        => null,
            'urutan'         => 3,
        ]);

        Message::create([
            'id_event'    => $event1->id,
            'id_pengirim' => $client->id,
            'isi_pesan'   => 'Halo, bagaimana progress persiapan venue untuk Jakarta Fun Run?',
        ]);

        Message::create([
            'id_event'    => $event1->id,
            'id_pengirim' => $eo->id,
            'isi_pesan'   => 'Venue sudah dikonfirmasi di area Monas. Semua persiapan berjalan lancar.',
        ]);

        $pesertaData = [
            ['id_pendaftaran' => 'JFR-001', 'nama_peserta' => 'Ahmad Fauzi', 'gender' => 'L', 'usia' => 28, 'kategori' => '5K', 'kat' => $kat5K, 'ukuran_jersey' => 'M', 'nominal_pembayaran' => 150000],
            ['id_pendaftaran' => 'JFR-002', 'nama_peserta' => 'Siti Nurhaliza', 'gender' => 'P', 'usia' => 24, 'kategori' => '5K', 'kat' => $kat5K, 'ukuran_jersey' => 'S', 'nominal_pembayaran' => 120000],
            ['id_pendaftaran' => 'JFR-003', 'nama_peserta' => 'Budi Hartono', 'gender' => 'L', 'usia' => 35, 'kategori' => '10K', 'kat' => $kat10K, 'ukuran_jersey' => 'L', 'nominal_pembayaran' => 250000],
            ['id_pendaftaran' => 'JFR-004', 'nama_peserta' => 'Dewi Sartika', 'gender' => 'P', 'usia' => 31, 'kategori' => '10K', 'kat' => $kat10K, 'ukuran_jersey' => 'M', 'nominal_pembayaran' => 250000],
            ['id_pendaftaran' => 'JFR-005', 'nama_peserta' => 'Rizky Pratama', 'gender' => 'L', 'usia' => 22, 'kategori' => '5K', 'kat' => $kat5K, 'ukuran_jersey' => 'M', 'nominal_pembayaran' => 150000],
            ['id_pendaftaran' => 'JFR-006', 'nama_peserta' => 'Nurul Hidayah', 'gender' => 'P', 'usia' => 27, 'kategori' => 'Fun Run', 'kat' => $katFunRun, 'ukuran_jersey' => 'S', 'nominal_pembayaran' => 100000],
            ['id_pendaftaran' => 'JFR-007', 'nama_peserta' => 'Hendra Wijaya', 'gender' => 'L', 'usia' => 42, 'kategori' => '10K', 'kat' => $kat10K, 'ukuran_jersey' => 'XL', 'nominal_pembayaran' => 250000],
            ['id_pendaftaran' => 'JFR-008', 'nama_peserta' => 'Fitri Ramadhani', 'gender' => 'P', 'usia' => 19, 'kategori' => 'Fun Run', 'kat' => $katFunRun, 'ukuran_jersey' => 'XS', 'nominal_pembayaran' => 100000],
            ['id_pendaftaran' => 'JFR-009', 'nama_peserta' => 'Agus Setiawan', 'gender' => 'L', 'usia' => 55, 'kategori' => '5K', 'kat' => $kat5K, 'ukuran_jersey' => 'L', 'nominal_pembayaran' => 120000],
            ['id_pendaftaran' => 'JFR-010', 'nama_peserta' => 'Maya Puspita', 'gender' => 'P', 'usia' => 33, 'kategori' => '10K', 'kat' => $kat10K, 'ukuran_jersey' => 'M', 'nominal_pembayaran' => 250000],
        ];

        foreach ($pesertaData as $p) {
            $kat = $p['kat'];
            unset($p['kat']);

            PesertaEvent::create(array_merge($p, [
                'id_event'          => $event1->id,
                'id_kategori_lomba' => $kat->id,
                'waktu_daftar'      => now()->subDays(rand(1, 30)),
            ]));
        }
    }
}
