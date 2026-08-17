<?php

namespace App\Http\Requests\Content;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveTeamMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->canManageUsers();
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_partner' => $this->boolean('is_partner'),
            'clear_partner_photo' => $this->boolean('clear_partner_photo'),
        ]);

        if ($this->input('partnered_at') === '') {
            $this->merge(['partnered_at' => null]);
        }
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'role' => ['required', 'string', 'max:160'],
            'oab' => ['nullable', 'string', 'max:40'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp,gif', 'max:5120'],
            'is_partner' => ['required', 'boolean'],
            'partnered_at' => ['nullable', 'date'],
            'partner_title' => ['required_if:is_partner,true', 'nullable', 'string', 'max:80'],
            'bio' => ['required_if:is_partner,true', 'nullable', 'string'],
            'photo_position' => ['nullable', Rule::in(['left', 'right'])],
            'partner_photo' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp,gif', 'max:5120'],
            'clear_partner_photo' => ['sometimes', 'boolean'],
            'from' => ['nullable', 'in:socios,equipe'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'photo.image' => 'Envie um arquivo de imagem válido.',
            'photo.mimes' => 'A foto deve ser JPEG, PNG, WEBP ou GIF.',
            'photo.max' => 'A foto deve ter no máximo 5 MB.',
            'partner_photo.image' => 'Envie um arquivo de imagem válido.',
            'partner_photo.mimes' => 'A foto deve ser JPEG, PNG, WEBP ou GIF.',
            'partner_photo.max' => 'A foto deve ter no máximo 5 MB.',
            'partner_title.required_if' => 'Informe o cargo para marcar esta pessoa como sócia.',
            'bio.required_if' => 'Informe a biografia para marcar esta pessoa como sócia.',
        ];
    }
}
