<?php

namespace App\Http\Controllers\Users;

use App\Actions\Fortify\CreateNewUser;
use App\Http\Controllers\Controller;
use App\Models\UserProfile;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;
use Inertia\Response;

class RegisterUserController extends Controller
{
    public function create(Request $request): Response
    {
        abort_unless($request->user()?->canManageUsers(), 403);

        return Inertia::render('users/Register', [
            'passwordRules' => Password::defaults()->toPasswordRulesString(),
            'roles' => UserProfile::options(),
        ]);
    }

    public function store(Request $request, CreateNewUser $creator): RedirectResponse
    {
        abort_unless($request->user()?->canManageUsers(), 403);

        event(new Registered($creator->create($request->all())));

        return to_route('users.register')->with('status', 'Usuário cadastrado com sucesso.');
    }
}
