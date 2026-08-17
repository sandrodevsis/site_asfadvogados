<?php

namespace App\Http\Requests\Content;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateAreasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->canManageUsers();
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'eyebrow' => ['required', 'string', 'max:80'],
            'title' => ['required', 'string', 'max:200'],
            'coming_soon' => ['nullable', 'string', 'max:80'],
            'tabs' => ['required', 'array', 'min:1'],
            'tabs.*.label' => ['required', 'string', 'max:80'],
            'tabs.*.tagline' => ['required', 'string', 'max:255'],
            'tabs.*.cta' => ['required', 'string', 'max:120'],
            'tabs.*.area_label' => ['required', 'string', 'max:80'],
        ];
    }
}
