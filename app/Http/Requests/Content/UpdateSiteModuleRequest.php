<?php

namespace App\Http\Requests\Content;

use App\Models\SiteModule;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSiteModuleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->canManageUsers();
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_published' => $this->boolean('is_published'),
        ]);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var SiteModule $module */
        $module = $this->route('site_module');

        $rules = [
            'title' => ['required', 'string', 'max:120'],
            'eyebrow' => ['required', 'string', 'max:80'],
            'heading' => ['required', 'string', 'max:200'],
            'is_published' => ['required', 'boolean'],
            'content' => ['required', 'array'],
        ];

        return match ($module->slug) {
            'areas' => [
                ...$rules,
                'content.coming_soon' => ['nullable', 'string', 'max:80'],
                'content.tabs' => ['required', 'array'],
                'content.tabs.*.label' => ['required', 'string', 'max:80'],
                'content.tabs.*.tagline' => ['required', 'string', 'max:255'],
                'content.tabs.*.cta' => ['required', 'string', 'max:120'],
                'content.tabs.*.area_label' => ['required', 'string', 'max:80'],
                'content.tabs.*.items' => ['required', 'array', 'min:1'],
                'content.tabs.*.items.*.num' => ['required', 'string', 'max:8'],
                'content.tabs.*.items.*.title' => ['required', 'string', 'max:120'],
                'content.tabs.*.items.*.desc' => ['required', 'string'],
            ],
            'valores' => [
                ...$rules,
                'content.items' => ['required', 'array', 'min:1'],
                'content.items.*.num' => ['required', 'string', 'max:8'],
                'content.items.*.title' => ['required', 'string', 'max:120'],
                'content.items.*.text' => ['required', 'string'],
            ],
            'equipe' => [
                ...$rules,
                'content.photo' => ['nullable', 'string', 'max:255'],
            ],
            'avaliacoes' => [
                ...$rules,
                'content.google_url' => ['nullable', 'string', 'max:500'],
                'content.google_label' => ['nullable', 'string', 'max:80'],
                'content.reviews' => ['required', 'array', 'min:1'],
                'content.reviews.*.name' => ['required', 'string', 'max:120'],
                'content.reviews.*.text' => ['required', 'string'],
                'content.reviews.*.stars' => ['nullable', 'integer', 'min:1', 'max:5'],
            ],
            default => $rules,
        };
    }
}
