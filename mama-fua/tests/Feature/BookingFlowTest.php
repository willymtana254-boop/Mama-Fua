<?php

namespace Tests\Feature;

use App\Models\MamaFuaProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_mama_fua_registration_creates_a_profile(): void
    {
        $this->post('/register', [
            'name' => 'Amina Worker',
            'email' => 'amina@example.com',
            'password' => 'Strong-password-123',
            'password_confirmation' => 'Strong-password-123',
            'role' => 'mama_fua',
            'phone' => '0712345678',
            'area' => 'Mnarani',
            'services' => 'Washing clothes',
        ])->assertRedirect('/dashboard');

        $user = User::where('email', 'amina@example.com')->firstOrFail();

        $this->assertDatabaseHas('mama_fua_profiles', [
            'user_id' => $user->id,
            'phone' => '0712345678',
            'area' => 'Mnarani',
            'services' => 'Washing clothes',
            'status' => 'pending',
        ]);
    }

    public function test_client_booking_is_saved_and_redirects_to_whatsapp(): void
    {
        $client = User::factory()->create(['role' => 'client']);
        $worker = User::factory()->create(['role' => 'mama_fua']);
        $profile = MamaFuaProfile::create([
            'user_id' => $worker->id,
            'phone' => '0712345678',
            'area' => 'Mnarani',
            'services' => 'Washing clothes',
            'status' => 'approved',
        ]);

        $response = $this->actingAs($client)->post(route('requests.store', $profile), [
            'services' => ['Washing clothes'],
            'size' => 'small',
            'day' => now()->addDay()->toDateString(),
            'time' => 'Morning',
            'location' => 'Mnarani, House 12',
        ]);

        $response->assertRedirect();
        $this->assertStringStartsWith(
            'https://wa.me/254712345678?text=',
            $response->headers->get('Location'),
        );
        $this->assertDatabaseHas('service_requests', [
            'client_id' => $client->id,
            'mama_fua_profile_id' => $profile->id,
            'services' => 'Washing clothes',
            'size' => 'small',
            'location' => 'Mnarani, House 12',
        ]);
    }

    public function test_mama_fua_dashboard_renders_for_a_worker(): void
    {
        $worker = User::factory()->create(['role' => 'mama_fua']);
        MamaFuaProfile::create([
            'user_id' => $worker->id,
            'phone' => '0712345678',
            'area' => 'Mnarani',
            'services' => 'Washing clothes',
        ]);

        $this->actingAs($worker)
            ->get(route('fua.dashboard'))
            ->assertOk();
    }
}
