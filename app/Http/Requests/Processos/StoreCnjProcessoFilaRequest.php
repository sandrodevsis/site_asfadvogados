<?php

namespace App\Http\Requests\Processos;

use App\Support\CnjSchema;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreCnjProcessoFilaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->canTrackProcesses();
    }

    protected function prepareForValidation(): void
    {
        $numero = CnjSchema::digits((string) $this->input('numero_processo'));
        $tribunal = strtolower(trim((string) $this->input('tribunal', 'tjdft')));

        $this->merge([
            'numero_processo' => $numero,
            'tribunal' => $tribunal !== '' ? $tribunal : 'tjdft',
        ]);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'numero_processo' => ['required', 'digits:20'],
            'tribunal' => ['required', 'string', 'max:20', 'alpha_num'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'numero_processo.required' => 'Informe o número do processo.',
            'numero_processo.digits' => 'Informe um número CNJ válido, com 20 dígitos.',
            'tribunal.required' => 'Informe o tribunal.',
        ];
    }
}
