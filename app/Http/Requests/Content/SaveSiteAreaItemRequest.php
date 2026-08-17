<?php

namespace App\Http\Requests\Content;

use App\Models\SiteModule;
use App\Support\SiteAreas;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SaveSiteAreaItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->canManageUsers();
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_enabled' => $this->boolean('is_enabled'),
        ]);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $module = SiteModule::query()->where('slug', 'areas')->firstOrFail();
        $tab = (string) $this->route('tab');
        $maxOrder = SiteAreas::tabExists($module, $tab)
            ? SiteAreas::maxOrder($module, $tab, $this->isMethod('POST'))
            : 1;

        return [
            'title' => ['required', 'string', 'max:120'],
            'desc' => ['required', 'string'],
            'order' => ['nullable', 'integer', 'min:1', 'max:'.$maxOrder],
            'is_enabled' => ['required', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Informe o título do card.',
            'desc.required' => 'Informe a descrição do card.',
            'order.min' => 'A ordem deve ser no mínimo 1.',
            'order.max' => 'A ordem não pode ser maior que a quantidade de cards.',
        ];
    }
}
