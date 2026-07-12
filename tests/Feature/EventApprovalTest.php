<?php

namespace Tests\Feature;

use App\Models\AppNotification;
use App\Models\ClientProfile;
use App\Models\Event;
use App\Models\EventKategoriLomba;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EventApprovalTest extends TestCase
{
    use RefreshDatabase;

    private function makeClient(): User
    {
        $user = User::factory()->client()->create();
        ClientProfile::create(['user_id' => $user->id, 'nama_pic' => $user->name]);

        return $user;
    }

    private function makeEo(): User
    {
        return User::factory()->eo()->create();
    }

    private function makePendingEvent(User $client): Event
    {
        $event = Event::create([
            'id_client' => $client->id,
            'nama_event' => 'Test Fun Run',
            'kategori_event' => 'Fun Run',
            'target_peserta' => 100,
            'tanggal_event' => now()->addMonth()->toDateString(),
            'status_event' => 'Pending',
        ]);

        EventKategoriLomba::create([
            'id_event' => $event->id,
            'nama_kategori' => '5K',
            'kuota' => 100,
            'urutan' => 0,
        ]);

        return $event;
    }

    public function test_eo_can_approve_pending_event(): void
    {
        $client = $this->makeClient();
        $eo = $this->makeEo();
        $event = $this->makePendingEvent($client);

        $response = $this->actingAs($eo)
            ->post(route('eo.events.approve', $event));

        $response->assertRedirect();
        $this->assertDatabaseHas('events', [
            'id' => $event->id,
            'status_event' => 'In Progress',
            'ditinjau_oleh' => $eo->id,
        ]);
    }

    public function test_eo_can_reject_pending_event_with_reason(): void
    {
        $client = $this->makeClient();
        $eo = $this->makeEo();
        $event = $this->makePendingEvent($client);

        $response = $this->actingAs($eo)
            ->post(route('eo.events.reject', $event), [
                'alasan_penolakan' => 'Dokumen TOR belum lengkap untuk diproses.',
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('events', [
            'id' => $event->id,
            'status_event' => 'Rejected',
            'alasan_penolakan' => 'Dokumen TOR belum lengkap untuk diproses.',
        ]);
    }

    public function test_reject_requires_alasan(): void
    {
        $client = $this->makeClient();
        $eo = $this->makeEo();
        $event = $this->makePendingEvent($client);

        $response = $this->actingAs($eo)
            ->from(route('eo.events.show', $event))
            ->post(route('eo.events.reject', $event), [
                'alasan_penolakan' => '',
            ]);

        $response->assertSessionHasErrors('alasan_penolakan');
        $this->assertDatabaseHas('events', [
            'id' => $event->id,
            'status_event' => 'Pending',
        ]);
    }
}
