<?php

namespace Tests\Feature;

use App\Models\ClientProfile;
use App\Models\Event;
use App\Models\EventKategoriLomba;
use App\Models\PesertaEvent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class PesertaImportTest extends TestCase
{
    use RefreshDatabase;

    private function makeEo(): User
    {
        return User::factory()->eo()->create();
    }

    private function makeEventWithCategory(): Event
    {
        $client = User::factory()->client()->create();
        ClientProfile::create(['user_id' => $client->id, 'nama_pic' => $client->name]);

        $event = Event::create([
            'id_client' => $client->id,
            'nama_event' => 'Import Test Run',
            'kategori_event' => 'Fun Run',
            'target_peserta' => 100,
            'tanggal_event' => now()->addMonth()->toDateString(),
            'status_event' => 'In Progress',
        ]);

        EventKategoriLomba::create([
            'id_event' => $event->id,
            'nama_kategori' => '5K',
            'kuota' => 50,
            'urutan' => 0,
        ]);

        return $event->fresh('kategoriLomba');
    }

    public function test_eo_can_import_valid_csv(): void
    {
        $eo = $this->makeEo();
        $event = $this->makeEventWithCategory();

        $csv = "id_pendaftaran,nama_peserta,gender,usia,kategori,ukuran_jersey,waktu_daftar,nominal_pembayaran\n"
            . "REG-001,Ahmad Fauzi,L,28,5K,M,2026-01-01,150000\n"
            . "REG-002,Siti Nurhaliza,P,24,5K,S,2026-01-02,120000\n";

        $file = UploadedFile::fake()->createWithContent('peserta.csv', $csv);

        $response = $this->actingAs($eo)
            ->post(route('eo.events.upload-csv.store', $event), [
                'csv_file' => $file,
            ]);

        $response->assertRedirect(route('eo.events.show', $event));
        $this->assertSame(2, PesertaEvent::where('id_event', $event->id)->count());
    }

    public function test_invalid_csv_returns_errors(): void
    {
        $eo = $this->makeEo();
        $event = $this->makeEventWithCategory();

        $csv = "id_pendaftaran,nama_peserta,gender,usia,kategori,ukuran_jersey,waktu_daftar,nominal_pembayaran\n"
            . "REG-001,,L,28,5K,M,2026-01-01,150000\n";

        $file = UploadedFile::fake()->createWithContent('peserta.csv', $csv);

        $response = $this->actingAs($eo)
            ->from(route('eo.events.upload-csv', $event))
            ->post(route('eo.events.upload-csv.store', $event), [
                'csv_file' => $file,
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertSame(0, PesertaEvent::where('id_event', $event->id)->count());
    }

    public function test_eo_can_download_template(): void
    {
        $eo = $this->makeEo();
        $event = $this->makeEventWithCategory();

        $response = $this->actingAs($eo)
            ->get(route('eo.events.peserta-template', $event));

        $response->assertOk();
        $this->assertStringContainsString('nama_peserta', $response->streamedContent());
    }
}
