<?php

namespace Tests\Feature;

use App\Models\ClientProfile;
use App\Models\EoReview;
use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EoReviewTest extends TestCase
{
    use RefreshDatabase;

    private function makeClient(): User
    {
        $user = User::factory()->client()->create();
        ClientProfile::create(['user_id' => $user->id, 'nama_pic' => $user->name]);

        return $user;
    }

    public function test_client_can_review_completed_event(): void
    {
        $client = $this->makeClient();
        $event = Event::create([
            'id_client' => $client->id,
            'nama_event' => 'Completed Run',
            'kategori_event' => 'Fun Run',
            'target_peserta' => 50,
            'tanggal_event' => now()->subDay()->toDateString(),
            'status_event' => 'Completed',
        ]);

        $response = $this->actingAs($client)
            ->post(route('client.events.review.store', $event), [
                'rating' => 4,
                'komentar' => 'EO bekerja dengan baik.',
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('eo_reviews', [
            'id_event' => $event->id,
            'id_client' => $client->id,
            'rating' => 4,
        ]);
    }

    public function test_client_cannot_review_in_progress_event(): void
    {
        $client = $this->makeClient();
        $event = Event::create([
            'id_client' => $client->id,
            'nama_event' => 'Running Event',
            'kategori_event' => 'Fun Run',
            'target_peserta' => 50,
            'tanggal_event' => now()->addMonth()->toDateString(),
            'status_event' => 'In Progress',
        ]);

        $response = $this->actingAs($client)
            ->from(route('client.events.show', $event))
            ->post(route('client.events.review.store', $event), [
                'rating' => 5,
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertDatabaseCount('eo_reviews', 0);
    }

    public function test_client_cannot_review_twice(): void
    {
        $client = $this->makeClient();
        $event = Event::create([
            'id_client' => $client->id,
            'nama_event' => 'Completed Run',
            'kategori_event' => 'Fun Run',
            'target_peserta' => 50,
            'tanggal_event' => now()->subDay()->toDateString(),
            'status_event' => 'Completed',
        ]);

        EoReview::create([
            'id_event' => $event->id,
            'id_client' => $client->id,
            'rating' => 5,
        ]);

        $response = $this->actingAs($client)
            ->post(route('client.events.review.store', $event), [
                'rating' => 3,
            ]);

        $response->assertSessionHas('error');
        $this->assertDatabaseCount('eo_reviews', 1);
    }
}
