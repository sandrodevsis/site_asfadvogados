<?php

namespace App\Http\Requests\Users;

use App\Concerns\ProfileValidationRules;
use App\Models\User;
use App\Models\UserProfile;
use App\Support\PhoneNumber;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    use ProfileValidationRules;

    public function authorize(): bool
    {
        return (bool) $this->user()?->canManageUsers();
    }

    protected function prepareForValidation(): void
    {
        $inactive = $this->boolean('inactive');

        $this->merge([
            'phone' => PhoneNumber::normalize($this->input('phone')),
            'inactive' => $inactive,
            'inactivated_at' => $inactive
                ? ($this->input('inactivated_at') ?: now()->toDateTimeString())
                : null,
            ...($this->exists('is_partner') ? ['is_partner' => $this->boolean('is_partner')] : []),
        ]);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var User $user */
        $user = $this->route('user');

        return [
            ...$this->profileRules($user->id),
            'user_profile_id' => [
                'required',
                'integer',
                Rule::exists(UserProfile::class, 'id')->where('is_active', true),
            ],
            'inactive' => ['required', 'boolean'],
            'inactivated_at' => ['nullable', 'date', 'required_if:inactive,true'],
            'is_partner' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            ...$this->phoneMessages(),
            'inactivated_at.required_if' => 'Informe a data da inativação.',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator): void {
            $user = $this->route('user');

            if ($this->boolean('inactive') && $user instanceof User && $user->is($this->user())) {
                $validator->errors()->add(
                    'inactive',
                    'Não é possível inativar o próprio usuário.',
                );
            }
        });
    }
}
