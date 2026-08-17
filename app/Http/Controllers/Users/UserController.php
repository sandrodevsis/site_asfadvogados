<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Http\Requests\Users\UpdateUserRequest;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    public function index(Request $request): Response
    {
        abort_unless($request->user()?->canManageUsers(), 403);

        $users = User::query()
            ->with('profile')
            ->orderBy('name')
            ->get()
            ->map(fn (User $user) => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'role_label' => $user->role_label,
                'is_partner' => $user->is_partner,
                'inactivated_at' => $user->inactivated_at?->toIso8601String(),
            ]);

        return Inertia::render('users/Index', [
            'users' => $users,
        ]);
    }

    public function edit(Request $request, User $user): Response
    {
        abort_unless($request->user()?->canManageUsers(), 403);

        return Inertia::render('users/Edit', [
            'editingUser' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'user_profile_id' => $user->user_profile_id,
                'is_partner' => $user->is_partner,
                'inactivated_at' => $user->inactivated_at?->timezone(config('app.timezone'))->format('Y-m-d\TH:i'),
                'inactive' => $user->isInactivated(),
            ],
            'roles' => UserProfile::options(),
        ]);
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $validated = $request->validated();

        $user->fill([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'user_profile_id' => $validated['user_profile_id'],
            'is_partner' => (bool) ($validated['is_partner'] ?? $user->is_partner),
        ]);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->syncInactivation(
            (bool) $validated['inactive'],
            $validated['inactivated_at'] ?? null,
        );

        $user->save();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Usuário atualizado.']);

        return to_route('users.edit', $user);
    }
}
