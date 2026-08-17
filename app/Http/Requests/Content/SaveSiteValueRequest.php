<?php

namespace App\Http\Requests\Content;

use App\Models\SiteModule;
use App\Support\SiteValues;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SaveSiteValueRequest extends FormRequest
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
        $module = SiteModule::query()->where('slug', 'valores')->firstOrFail();
        $maxOrder = SiteValues::maxOrder($module, $this->isMethod('POST'));

        return [
            'title' => ['required', 'string', 'max:120'],
            'text' => ['required', 'string'],
            'order' => ['nullable', 'integer', 'min:1', 'max:'.$maxOrder],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Informe o título do valor.',
            'text.required' => 'Informe o texto do valor.',
            'order.min' => 'A ordem deve ser no mínimo 1.',
            'order.max' => 'A ordem não pode ser maior que a quantidade de valores.',
        ];
    }
}
