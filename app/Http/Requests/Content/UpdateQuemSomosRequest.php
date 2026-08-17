<?php

namespace App\Http\Requests\Content;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateQuemSomosRequest extends FormRequest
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
            'body' => ['required', 'string'],
            'stat1Value' => ['required', 'string', 'max:40'],
            'stat1Label' => ['required', 'string', 'max:80'],
            'stat2Value' => ['required', 'string', 'max:40'],
            'stat2Label' => ['required', 'string', 'max:80'],
            'stat3Value' => ['required', 'string', 'max:40'],
            'stat3Label' => ['required', 'string', 'max:80'],
        ];
    }
}
