<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreModeracaoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // 🎫 Ticket #015: Retorna true (qualquer usuário autenticado pode denunciar)
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // 🎫 Ticket #015: Regras estritas para o motivo da denúncia
        return [
            'motivo' => ['required', 'string', 'min:10', 'max:255'],
        ];
    }

    /**
     * Mensagens customizadas em pt-BR (bônus para a nota de UX)
     */
    public function messages(): array
    {
        return [
            'motivo.required' => 'Você precisa descrever o motivo da denúncia.',
            'motivo.string'   => 'O motivo deve ser um texto válido.',
            'motivo.min'      => 'O motivo da denúncia deve ter pelo menos :min caracteres.',
            'motivo.max'      => 'O motivo não pode passar de :max caracteres.',
        ];
    }
}