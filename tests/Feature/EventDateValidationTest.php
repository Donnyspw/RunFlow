<?php

namespace Tests\Feature;

use App\Models\AppNotification;
use App\Models\ClientProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventDateValidationTest extends TestCase
{
    use RefreshDatabase;

    private function makeClient(): User
    {
        $user = User::factory()->client()->create();
        ClientProfile::create(['user_id' => $user->id, 'nama_pic' => $user->name]);

        return $user;
    }

    public function test_past_event_date_is_rejected(): void
    {
        $client = $this->makeClient();
        User::factory()->eo()->create();

        $response = $this->actingAs($client)
            ->from(route('client.events.create'))
            ->post(route('client.events.store'), [
                'nama_event' => 'Past Event',
                'kategori_event' => 'Fun Run',
                'target_peserta' => 100,
                'tanggal_event' => now()->subDay()->toDateString(),
                'kategori_lomba' => [
                    ['nama' => '5K', 'kuota' => 100],
                ],
            ]);

        $response->assertSessionHasErrors('tanggal_event');
        $this->assertDatabaseCount('events', 0);
    }

    public function test_future_event_date_creates_event_and_notifies_eo(): void
    {
        $client = $this->makeClient();
        $eo = User::factory()->eo()->create();

        $response = $this->actingAs($client)
            ->post(route('client.events.store'), [
                'nama_event' => 'Future Fun Run',
                'kategori_event' => 'Fun Run',
                'target_peserta' => 100,
                'tanggal_event' => now()->addDays(14)->toDateString(),
                'kategori_lomba' => [
                    ['nama' => '5K', 'kuota' => 100],
                ],
            ]);

        $response->assertRedirect(route('client.dashboard'));
        $this->assertDatabaseHas('events', [
            'nama_event' => 'Future Fun Run',
            'status_event' => 'Pending',
        ]);
        $this->assertDatabaseHas('app_notifications', [
            'user_id' => $eo->id,
            'type' => 'event_submitted',
        ]);
        $this->assertSame(1, AppNotification::count());
    }
}
