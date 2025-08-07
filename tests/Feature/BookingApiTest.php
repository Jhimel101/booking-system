<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Service;
use App\Models\Booking;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_create_booking()
    {
        $user = User::factory()->create();
        $service = Service::factory()->create();

        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/bookings', [
                'service_id' => $service->id,
                'booking_date' => now()->addDay()->toDateTimeString()
            ]);

        $response->assertStatus(201)
            ->assertJsonFragment([
                'service_id' => $service->id,
                'status' => 'confirmed',
            ]);

        $this->assertDatabaseHas('bookings', [
            'user_id' => $user->id,
            'service_id' => $service->id,
        ]);
    }

    public function test_customer_cannot_book_in_the_past()
    {
        $user = User::factory()->create();
        $service = Service::factory()->create();

        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/bookings', [
                'service_id' => $service->id,
                'booking_date' => now()->subDay()->toDateTimeString()
            ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['booking_date']);
    }
}
