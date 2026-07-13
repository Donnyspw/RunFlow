<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Message;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MessageDeleteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
    }

    public function test_sender_can_delete_own_message_and_attachment(): void
    {
        [$client, $event] = $this->makeClientAndEvent();
        $path = UploadedFile::fake()
            ->create('brief.pdf', 20, 'application/pdf')
            ->store("chat-attachments/{$event->id}", 'local');

        $message = Message::create([
            'id_event' => $event->id,
            'id_pengirim' => $client->id,
            'isi_pesan' => 'Dokumen briefing',
            'attachment_path' => $path,
            'attachment_name' => 'brief.pdf',
            'attachment_mime' => 'application/pdf',
            'attachment_size' => 20480,
        ]);

        $this->actingAs($client)
            ->deleteJson(route('client.messages.destroy', [$event, $message]))
            ->assertOk()
            ->assertJsonPath('is_deleted', true)
            ->assertJsonPath('isi_pesan', null)
            ->assertJsonPath('attachment_url', null);

        $message->refresh();
        $this->assertNotNull($message->deleted_at);
        $this->assertNull($message->isi_pesan);
        $this->assertNull($message->attachment_path);
        Storage::disk('local')->assertMissing($path);
    }

    public function test_other_user_cannot_delete_someone_elses_message(): void
    {
        [$client, $event] = $this->makeClientAndEvent();
        $eo = User::factory()->eo()->create();

        $message = Message::create([
            'id_event' => $event->id,
            'id_pengirim' => $client->id,
            'isi_pesan' => 'Rahasia client',
        ]);

        $this->actingAs($eo)
            ->deleteJson(route('eo.messages.destroy', [$event, $message]))
            ->assertForbidden();

        $this->assertDatabaseHas('messages', [
            'id' => $message->id,
            'isi_pesan' => 'Rahasia client',
            'deleted_at' => null,
        ]);
    }

    public function test_fetch_returns_recently_deleted_messages_for_sync(): void
    {
        [$client, $event] = $this->makeClientAndEvent();
        $eo = User::factory()->eo()->create();

        $message = Message::create([
            'id_event' => $event->id,
            'id_pengirim' => $eo->id,
            'isi_pesan' => 'Akan dihapus',
        ]);

        $this->actingAs($eo)
            ->deleteJson(route('eo.messages.destroy', [$event, $message]))
            ->assertOk();

        $this->actingAs($client)
            ->getJson(route('client.messages.fetch', [
                'event' => $event,
                'after_id' => $message->id,
                'since' => now()->subMinute()->toIso8601String(),
            ]))
            ->assertOk()
            ->assertJsonPath('0.id', $message->id)
            ->assertJsonPath('0.is_deleted', true);
    }

    /**
     * @return array{User, Event}
     */
    private function makeClientAndEvent(): array
    {
        $client = User::factory()->client()->create();
        $event = Event::create([
            'id_client' => $client->id,
            'nama_event' => 'RunFlow Delete Test',
            'kategori_event' => 'Fun Run',
            'target_peserta' => 100,
            'tanggal_event' => now()->addMonth()->toDateString(),
            'status_event' => 'In Progress',
        ]);

        return [$client, $event];
    }
}
