<?php

namespace Tests\Feature;

use App\Models\AppNotification;
use App\Models\ClientProfile;
use App\Models\Event;
use App\Models\EventKategoriLomba;
use App\Models\EventProgress;
use App\Models\PesertaEvent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
        $this->assertDatabaseHas('app_notifications', [
            'user_id' => $client->id,
            'type' => 'event_approved',
            'id_event' => $event->id,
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
        $this->assertDatabaseHas('app_notifications', [
            'user_id' => $client->id,
            'type' => 'event_rejected',
            'id_event' => $event->id,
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

    public function test_eo_can_unreject_to_in_progress(): void
    {
        $client = $this->makeClient();
        $eo = $this->makeEo();
        $event = $this->makePendingEvent($client);
        $event->update([
            'status_event' => 'Rejected',
            'alasan_penolakan' => 'Dokumen TOR belum lengkap untuk diproses.',
            'ditinjau_pada' => now(),
            'ditinjau_oleh' => $eo->id,
        ]);

        $response = $this->actingAs($eo)
            ->post(route('eo.events.unreject', $event));

        $response->assertRedirect();
        $this->assertDatabaseHas('events', [
            'id' => $event->id,
            'status_event' => 'In Progress',
            'alasan_penolakan' => null,
        ]);
        $this->assertDatabaseHas('app_notifications', [
            'user_id' => $client->id,
            'type' => 'event_unrejected',
            'id_event' => $event->id,
        ]);
    }

    public function test_rejected_cannot_jump_to_completed_via_update_status(): void
    {
        $client = $this->makeClient();
        $eo = $this->makeEo();
        $event = $this->makePendingEvent($client);
        $event->update([
            'status_event' => 'Rejected',
            'alasan_penolakan' => 'Dokumen TOR belum lengkap untuk diproses.',
        ]);

        $response = $this->actingAs($eo)
            ->from(route('eo.events.show', $event))
            ->patch(route('eo.events.update-status', $event), [
                'status_event' => 'Completed',
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('events', [
            'id' => $event->id,
            'status_event' => 'Rejected',
        ]);
    }

    public function test_rejected_cannot_use_update_status_to_in_progress(): void
    {
        $client = $this->makeClient();
        $eo = $this->makeEo();
        $event = $this->makePendingEvent($client);
        $event->update([
            'status_event' => 'Rejected',
            'alasan_penolakan' => 'Dokumen TOR belum lengkap untuk diproses.',
        ]);

        $response = $this->actingAs($eo)
            ->from(route('eo.events.show', $event))
            ->patch(route('eo.events.update-status', $event), [
                'status_event' => 'In Progress',
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('events', [
            'id' => $event->id,
            'status_event' => 'Rejected',
        ]);
    }

    public function test_in_progress_cannot_complete_without_peserta(): void
    {
        $client = $this->makeClient();
        $eo = $this->makeEo();
        $event = $this->makePendingEvent($client);
        $event->update(['status_event' => 'In Progress']);

        EventProgress::create([
            'id_event' => $event->id,
            'nama_tahapan' => 'Persiapan',
            'status_tahapan' => 'Done',
            'urutan' => 1,
        ]);

        $response = $this->actingAs($eo)
            ->from(route('eo.events.show', $event))
            ->patch(route('eo.events.update-status', $event), [
                'status_event' => 'Completed',
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('events', [
            'id' => $event->id,
            'status_event' => 'In Progress',
        ]);
    }

    public function test_in_progress_cannot_complete_with_unfinished_progress(): void
    {
        $client = $this->makeClient();
        $eo = $this->makeEo();
        $event = $this->makePendingEvent($client);
        $event->update(['status_event' => 'In Progress']);

        $kategori = $event->kategoriLomba()->first();
        PesertaEvent::create([
            'id_event' => $event->id,
            'id_kategori_lomba' => $kategori->id,
            'id_pendaftaran' => 'REG-001',
            'nama_peserta' => 'Ahmad',
            'gender' => 'L',
            'usia' => 25,
            'kategori' => $kategori->nama_kategori,
            'ukuran_jersey' => 'M',
            'waktu_daftar' => now(),
            'nominal_pembayaran' => 150000,
        ]);

        EventProgress::create([
            'id_event' => $event->id,
            'nama_tahapan' => 'Persiapan',
            'status_tahapan' => 'On Progress',
            'urutan' => 1,
        ]);

        $response = $this->actingAs($eo)
            ->from(route('eo.events.show', $event))
            ->patch(route('eo.events.update-status', $event), [
                'status_event' => 'Completed',
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('events', [
            'id' => $event->id,
            'status_event' => 'In Progress',
        ]);
    }

    public function test_in_progress_can_complete_when_ready(): void
    {
        $client = $this->makeClient();
        $eo = $this->makeEo();
        $event = $this->makePendingEvent($client);
        $event->update(['status_event' => 'In Progress']);

        $kategori = $event->kategoriLomba()->first();
        PesertaEvent::create([
            'id_event' => $event->id,
            'id_kategori_lomba' => $kategori->id,
            'id_pendaftaran' => 'REG-001',
            'nama_peserta' => 'Ahmad',
            'gender' => 'L',
            'usia' => 25,
            'kategori' => $kategori->nama_kategori,
            'ukuran_jersey' => 'M',
            'waktu_daftar' => now(),
            'nominal_pembayaran' => 150000,
        ]);

        EventProgress::create([
            'id_event' => $event->id,
            'nama_tahapan' => 'Persiapan',
            'status_tahapan' => 'Done',
            'urutan' => 1,
        ]);
        EventProgress::create([
            'id_event' => $event->id,
            'nama_tahapan' => 'Pelaksanaan',
            'status_tahapan' => 'Done',
            'urutan' => 2,
        ]);

        $response = $this->actingAs($eo)
            ->patch(route('eo.events.update-status', $event), [
                'status_event' => 'Completed',
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('events', [
            'id' => $event->id,
            'status_event' => 'Completed',
        ]);
        $this->assertDatabaseHas('app_notifications', [
            'user_id' => $client->id,
            'type' => 'event_completed',
            'id_event' => $event->id,
        ]);
    }

    public function test_completed_is_terminal(): void
    {
        $client = $this->makeClient();
        $eo = $this->makeEo();
        $event = $this->makePendingEvent($client);
        $event->update(['status_event' => 'Completed']);

        $response = $this->actingAs($eo)
            ->from(route('eo.events.show', $event))
            ->patch(route('eo.events.update-status', $event), [
                'status_event' => 'Pending',
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('events', [
            'id' => $event->id,
            'status_event' => 'Completed',
        ]);
    }

    public function test_in_progress_cannot_go_back_to_pending(): void
    {
        $client = $this->makeClient();
        $eo = $this->makeEo();
        $event = $this->makePendingEvent($client);
        $event->update(['status_event' => 'In Progress']);

        $response = $this->actingAs($eo)
            ->from(route('eo.events.show', $event))
            ->patch(route('eo.events.update-status', $event), [
                'status_event' => 'Pending',
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('events', [
            'id' => $event->id,
            'status_event' => 'In Progress',
        ]);
    }

    public function test_client_can_view_notifications(): void
    {
        $client = $this->makeClient();
        $event = $this->makePendingEvent($client);

        AppNotification::create([
            'user_id' => $client->id,
            'type' => 'event_approved',
            'id_event' => $event->id,
            'pesan' => 'Event disetujui.',
        ]);

        $this->actingAs($client)
            ->get(route('client.notifications.index'))
            ->assertOk()
            ->assertSee('Event disetujui.');
    }
}
