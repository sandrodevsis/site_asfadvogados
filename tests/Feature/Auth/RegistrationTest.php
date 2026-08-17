<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_view_registration_screen(): void
    {
        $this->get(route('users.register'))
            ->assertRedirect(route('login'));
    }

    public function test_guests_cannot_register_users(): void
    {
        $this->post(route('users.register.store'), [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'phone' => '61982777896',
            'user_profile_id' => UserProfile::idBySlug(UserProfile::VENDEDOR),
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertRedirect(route('login'));

        $this->assertDatabaseMissing('users', [
            'email' => 'test@example.com',
        ]);
    }

    public function test_non_admin_users_cannot_view_registration_screen(): void
    {
        $seller = User::factory()->create();
        $seller->update(['user_profile_id' => UserProfile::idBySlug(UserProfile::VENDEDOR)]);

        $this->actingAs($seller)
            ->get(route('users.register'))
            ->assertForbidden();
    }

    public function test_authenticated_admins_can_view_registration_screen(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->get(route('users.register'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('users/Register')
                ->has('roles', 7));
    }

    public function test_authenticated_admins_can_register_new_users_with_profile(): void
    {
        $admin = User::factory()->create();
        $lawyerProfileId = UserProfile::idBySlug(UserProfile::ADVOGADO);

        $response = $this->actingAs($admin)->post(route('users.register.store'), [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'phone' => '61982777896',
            'user_profile_id' => $lawyerProfileId,
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertRedirect(route('users.register'));
        $this->assertAuthenticatedAs($admin);
        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
            'name' => 'Test User',
            'phone' => '5561982777896',
            'user_profile_id' => $lawyerProfileId,
        ]);
    }

    public function test_registration_requires_a_valid_profile(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)->post(route('users.register.store'), [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'phone' => '61982777896',
            'user_profile_id' => 999999,
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertSessionHasErrors('user_profile_id');
    }

    public function test_registration_requires_a_valid_phone(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)->post(route('users.register.store'), [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'phone' => '123',
            'user_profile_id' => UserProfile::idBySlug(UserProfile::ADVOGADO),
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertSessionHasErrors('phone');
    }
}
