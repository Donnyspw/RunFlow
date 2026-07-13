<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Message;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MessageAttachmentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
    }

    public function test_client_can_send_an_image_without_text(): void
    {
        [$client, $event] = $this->makeClientAndEvent();
        $image = UploadedFile::fake()->create('route-map.png', 120, 'image/png');

        $response = $this->actingAs($client)->postJson(
            route('client.messages.store', $event),
            ['attachment' => $image],
        );

        $response
            ->assertCreated()
            ->assertJsonPath('isi_pesan', null)
            ->assertJsonPath('attachment_name', 'route-map.png')
            ->assertJsonPath('attachment_mime', 'image/png')
            ->assertJsonPath('attachment_is_image', true);

        $message = Message::firstOrFail();
        Storage::disk('local')->assertExists($message->attachment_path);
        $this->assertNull($message->isi_pesan);
    }

    public function test_eo_can_send_a_document_with_text_and_client_can_fetch_it(): void
    {
        [$client, $event] = $this->makeClientAndEvent();
        $eo = User::factory()->eo()->create();
        $document = UploadedFile::fake()->create('rundown.pdf', 250, 'application/pdf');

        $this->actingAs($eo)->postJson(
            route('eo.messages.store', $event),
            [
                'isi_pesan' => 'Rundown terbaru.',
                'attachment' => $document,
            ],
        )->assertCreated();

        $this->actingAs($client)
            ->getJson(route('client.messages.fetch', $event))
            ->assertOk()
            ->assertJsonPath('0.isi_pesan', 'Rundown terbaru.')
            ->assertJsonPath('0.attachment_name', 'rundown.pdf')
            ->assertJsonPath('0.attachment_is_image', false)
            ->assertJsonStructure(['0' => ['attachment_url', 'attachment_size']]);
    }

    public function test_event_participants_can_open_attachment_but_other_client_cannot(): void
    {
        [$client, $event] = $this->makeClientAndEvent();
        $otherClient = User::factory()->client()->create();
        $path = UploadedFile::fake()
            ->create('brief.txt', 5, 'text/plain')
            ->store("chat-attachments/{$event->id}", 'local');

        $message = Message::create([
            'id_event' => $event->id,
            'id_pengirim' => $client->id,
            'attachment_path' => $path,
            'attachment_name' => 'brief.txt',
            'attachment_mime' => 'text/plain',
            'attachment_size' => 5120,
        ]);

        $this->actingAs($client)
            ->get(route('messages.attachment', $message))
            ->assertOk()
            ->assertDownload('brief.txt');

        $this->actingAs($otherClient)
            ->get(route('messages.attachment', $message))
            ->assertForbidden();
    }

    public function test_message_requires_text_or_attachment_and_rejects_unsafe_files(): void
    {
        [$client, $event] = $this->makeClientAndEvent();

        $missingResponse = $this->actingAs($client)
            ->postJson(route('client.messages.store', $event), [])
            ->assertUnprocessable();
        $this->assertArrayHasKey('isi_pesan', $missingResponse->json('errors'));
        $this->assertArrayHasKey('attachment', $missingResponse->json('errors'));

        $unsafeResponse = $this->actingAs($client)
            ->post(
                route('client.messages.store', $event),
                ['attachment' => UploadedFile::fake()->createWithContent('payload.php', '<?php echo "unsafe";')],
                ['Accept' => 'application/json'],
            )
            ->assertUnprocessable();
        $this->assertArrayHasKey('attachment', $unsafeResponse->json('errors'));

        $this->assertDatabaseCount('messages', 0);
    }

    /**
     * @return array{User, Event}
     */
    private function makeClientAndEvent(): array
    {
        $client = User::factory()->client()->create();
        $event = Event::create([
            'id_client' => $client->id,
            'nama_event' => 'RunFlow Attachment Test',
            'kategori_event' => 'Fun Run',
            'target_peserta' => 100,
            'tanggal_event' => now()->addMonth()->toDateString(),
            'status_event' => 'In Progress',
        ]);

        return [$client, $event];
    }
}
