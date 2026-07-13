<?php

namespace Tests\Feature;

use App\Http\Controllers\Client\EventController;
use App\Models\AiChat;
use App\Models\ClientProfile;
use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LlmAmbiguousQuestionTest extends TestCase
{
    use RefreshDatabase;

    public function test_ambiguous_question_returns_clarification(): void
    {
        $client = User::factory()->client()->create();
        ClientProfile::create(['user_id' => $client->id, 'nama_pic' => $client->name]);

        $event = Event::create([
            'id_client' => $client->id,
            'nama_event' => 'AI Test Run',
            'kategori_event' => 'Fun Run',
            'target_peserta' => 100,
            'tanggal_event' => now()->addMonth()->toDateString(),
            'status_event' => 'In Progress',
        ]);

        $response = $this->actingAs($client)
            ->postJson(route('client.events.chat', $event), [
                'pertanyaan' => 'gimana',
            ]);

        $response->assertOk();
        $response->assertJsonFragment([
            'pertanyaan' => 'gimana',
        ]);
        $this->assertStringContainsString('terlalu umum', $response->json('jawaban'));
        $this->assertDatabaseHas('ai_chats', [
            'id_event' => $event->id,
            'pertanyaan' => 'gimana',
        ]);
        $this->assertSame(1, AiChat::count());
    }

    public function test_short_question_with_a_clear_metric_is_not_ambiguous(): void
    {
        $controller = app(EventController::class);
        $method = new \ReflectionMethod($controller, 'isAmbiguousQuestion');

        $this->assertFalse($method->invoke($controller, 'kuota 5k'));
        $this->assertFalse($method->invoke($controller, 'peserta?'));
        $this->assertTrue($method->invoke($controller, 'gimana'));
    }
}
