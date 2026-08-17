<?php

namespace Tests\Feature\Users;

use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_admin_cannot_view_users_index(): void
    {
        $user = User::factory()->create();
        $user->update(['user_profile_id' => UserProfile::idBySlug(UserProfile::VENDEDOR)]);

        $this->actingAs($user)
            ->get(route('users.index'))
            ->assertForbidden();
    }

    public function test_admin_can_view_users_index(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->get(route('users.index'))
            ->assertOk();
    }

    public function test_edit_page_receives_the_registered_user_data(): void
    {
        $admin = User::factory()->create();
        $target = User::factory()->create([
            'name' => 'Ana Souza',
            'email' => 'ana.souza@asfadvogados.com.br',
            'phone' => '5561982777896',
        ]);
        $target->update(['user_profile_id' => UserProfile::idBySlug(UserProfile::ADVOGADO)]);

        $this->actingAs($admin)
            ->get(route('users.edit', $target))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('users/Edit')
                ->where('editingUser.id', $target->id)
                ->where('editingUser.name', 'Ana Souza')
                ->where('editingUser.email', 'ana.souza@asfadvogados.com.br')
                ->where('editingUser.phone', '5561982777896')
                ->where('editingUser.user_profile_id', $target->user_profile_id)
                ->where('editingUser.is_partner', false)
                ->where('editingUser.inactive', false));
    }

    public function test_admin_can_inactivate_another_user_with_date(): void
    {
        $admin = User::factory()->create();
        $target = User::factory()->create();
        $target->update(['user_profile_id' => UserProfile::idBySlug(UserProfile::ADVOGADO)]);

        $this->actingAs($admin)
            ->put(route('users.update', $target), [
                'name' => $target->name,
                'email' => $target->email,
                'phone' => $target->phone,
                'user_profile_id' => $target->user_profile_id,
                'inactive' => '1',
                'inactivated_at' => '2026-08-12T10:30',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('users.edit', $target));

        $target->refresh();

        $this->assertTrue($target->isInactivated());
        $this->assertSame('2026-08-12 10:30:00', $target->inactivated_at?->timezone(config('app.timezone'))->format('Y-m-d H:i:s'));
    }

    public function test_admin_cannot_inactivate_themselves(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->from(route('users.edit', $admin))
            ->put(route('users.update', $admin), [
                'name' => $admin->name,
                'email' => $admin->email,
                'phone' => $admin->phone,
                'user_profile_id' => $admin->user_profile_id,
                'inactive' => '1',
                'inactivated_at' => now()->format('Y-m-d\TH:i'),
            ])
            ->assertSessionHasErrors('inactive')
            ->assertRedirect(route('users.edit', $admin));

        $this->assertFalse($admin->refresh()->isInactivated());
    }

    public function test_admin_can_reactivate_a_user(): void
    {
        $admin = User::factory()->create();
        $target = User::factory()->inactivated()->create();

        $this->actingAs($admin)
            ->put(route('users.update', $target), [
                'name' => $target->name,
                'email' => $target->email,
                'phone' => $target->phone,
                'user_profile_id' => $target->user_profile_id,
                'inactive' => '0',
            ])
            ->assertSessionHasNoErrors();

        $this->assertFalse($target->refresh()->isInactivated());
    }

    public function test_admin_can_mark_a_user_as_partner(): void
    {
        $admin = User::factory()->create();
        $target = User::factory()->create();
        $target->update(['user_profile_id' => UserProfile::idBySlug(UserProfile::ADVOGADO)]);

        $this->actingAs($admin)
            ->put(route('users.update', $target), [
                'name' => $target->name,
                'email' => $target->email,
                'phone' => $target->phone,
                'user_profile_id' => $target->user_profile_id,
                'inactive' => '0',
                'is_partner' => '1',
            ])
            ->assertSessionHasNoErrors();

        $this->assertTrue($target->refresh()->is_partner);
    }
}
