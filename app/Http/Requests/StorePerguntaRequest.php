<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePerguntaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'evento_id' => $this->route('id') ?? $this->route('evento'),
        ]);
    }

    public function rules(): array
    {
        return [
            'texto'     => ['required', 'string', 'min:10', 'max:255'],
            'evento_id' => ['required', 'integer', 'exists:eventos,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'texto.required'     => 'O texto da pergunta é obrigatório.',
            'texto.string'       => 'O texto da pergunta deve ser válido.',
            'texto.min'          => 'A pergunta deve ter pelo menos :min caracteres.',
            'texto.max'          => 'A pergunta não pode passar de :max caracteres.',
            'evento_id.required' => 'O evento é obrigatório.',
            'evento_id.integer'  => 'O identificador do evento é inválido.',
            'evento_id.exists'   => 'O evento informado não existe.',
        ];
    }
}