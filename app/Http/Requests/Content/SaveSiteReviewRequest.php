<?php

namespace App\Http\Requests\Content;

use App\Models\SiteModule;
use App\Support\SiteReviews;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SaveSiteReviewRequest extends FormRequest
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
        $module = SiteModule::query()->where('slug', 'avaliacoes')->firstOrFail();
        $maxOrder = SiteReviews::maxOrder($module, $this->isMethod('POST'));

        return [
            'name' => ['required', 'string', 'max:120'],
            'text' => ['required', 'string'],
            'stars' => ['required', 'integer', 'min:1', 'max:5'],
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
            'name.required' => 'Informe o nome do cliente.',
            'text.required' => 'Informe o texto da avaliação.',
            'stars.required' => 'Informe a quantidade de estrelas.',
            'order.min' => 'A ordem deve ser no mínimo 1.',
            'order.max' => 'A ordem não pode ser maior que a quantidade de avaliações.',
        ];
    }
}
