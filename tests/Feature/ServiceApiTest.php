<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_view_services()
    {
        // Create a user and a token
        $user = User::factory()->create();

        // Create some services
        Service::factory()->count(3)->create();

        $response = $this->actingAs($user, 'sanctum')
            ->getJson('/api/services');

        $response->assertStatus(200)
            ->assertJsonCount(3, 'services');
    }

    public function test_admin_can_create_service()
    {
        $admin = User::factory()->create([
            'is_admin' => true
        ]);

        $payload = [
            'name' => 'Facial',
            'description' => 'High quality products for skin care',
            'price' => 500,
            'status' => true
        ];

        $response = $this->actingAs($admin, 'sanctum')
            ->postJson('/api/admin/services', $payload);

        $response->assertStatus(201)
            ->assertJsonFragment(['name' => 'Facial']);
    }

    public function test_non_admin_cannot_create_service()
    {
        $user = User::factory()->create(['is_admin' => false]);

        $payload = [
            'name' => 'Blowouts',
            'description' => 'A service where the hair is washed, conditioned, and styled using a hairdryer and styling tools for a polished look. ',
            'price' => 300,
            'status' => 'active'
        ];

        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/admin/services', $payload);

        $response->assertStatus(403);
    }
}
