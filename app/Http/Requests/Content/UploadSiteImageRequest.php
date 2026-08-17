<?php

namespace App\Http\Requests\Content;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UploadSiteImageRequest extends FormRequest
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
            'photo' => ['required_without:clear', 'nullable', 'image', 'mimes:jpeg,jpg,png,webp,gif', 'max:5120'],
            'target' => ['nullable', Rule::in(['photo', 'partner_photo'])],
            'clear' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'photo.required' => 'Selecione uma imagem para enviar.',
            'photo.image' => 'Envie um arquivo de imagem válido.',
            'photo.mimes' => 'A foto deve ser JPEG, PNG, WEBP ou GIF.',
            'photo.max' => 'A foto deve ter no máximo 5 MB.',
        ];
    }
}
