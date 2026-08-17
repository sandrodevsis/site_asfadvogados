<?php

namespace App\Http\Requests\Content;

use App\Models\SiteModule;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSiteModuleSortOrderRequest extends FormRequest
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
        $max = max(1, SiteModule::query()->count());

        return [
            'sort_order' => ['required', 'integer', 'min:1', 'max:'.$max],
        ];
    }
}
