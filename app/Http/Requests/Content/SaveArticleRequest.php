<?php

namespace App\Http\Requests\Content;

use App\Models\Article;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->canManageUsers();
    }

    protected function prepareForValidation(): void
    {
        $slug = $this->input('slug');

        if (is_string($slug) && trim($slug) === '') {
            $slug = null;
        }

        $this->merge([
            'slug' => is_string($slug) ? $slug : null,
            'is_enabled' => $this->boolean('is_enabled'),
        ]);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var Article|null $article */
        $article = $this->route('article');
        $maxOrder = Article::query()->count() + ($this->isMethod('POST') ? 1 : 0);

        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:120',
                'alpha_dash',
                Rule::unique('articles', 'slug')->ignore($article?->id),
            ],
            'tag' => ['required', 'string', 'max:80'],
            'excerpt' => ['required', 'string', 'max:500'],
            'body' => ['required', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:1', 'max:'.max(1, $maxOrder)],
            'is_enabled' => ['required', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Informe o título do artigo.',
            'tag.required' => 'Informe a tag do artigo.',
            'excerpt.required' => 'Informe o resumo do artigo.',
            'body.required' => 'Informe o conteúdo do artigo.',
            'slug.unique' => 'Este slug já está em uso.',
            'slug.alpha_dash' => 'Use apenas letras, números, hífens e underlines no slug.',
        ];
    }
}
