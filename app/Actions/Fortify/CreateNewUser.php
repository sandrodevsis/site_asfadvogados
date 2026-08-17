<?php

namespace App\Actions\Fortify;

use App\Concerns\PasswordValidationRules;
use App\Concerns\ProfileValidationRules;
use App\Models\User;
use App\Models\UserProfile;
use App\Support\PhoneNumber;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules, ProfileValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, mixed>  $input
     */
    public function create(array $input): User
    {
        $input['phone'] = PhoneNumber::normalize($input['phone'] ?? null);
        $input['is_partner'] = filter_var($input['is_partner'] ?? false, FILTER_VALIDATE_BOOLEAN);

        Validator::make($input, [
            ...$this->profileRules(),
            'user_profile_id' => [
                'required',
                'integer',
                Rule::exists(UserProfile::class, 'id')->where('is_active', true),
            ],
            'password' => $this->passwordRules(),
            'is_partner' => ['sometimes', 'boolean'],
        ], $this->phoneMessages())->validate();

        return User::create([
            'name' => $input['name'],
            'email' => $input['email'],
            'phone' => $input['phone'],
            'user_profile_id' => $input['user_profile_id'],
            'password' => $input['password'],
            'email_verified_at' => now(),
            'is_partner' => $input['is_partner'],
        ]);
    }
}
