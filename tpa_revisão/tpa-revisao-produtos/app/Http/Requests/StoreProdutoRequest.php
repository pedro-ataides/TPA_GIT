<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProdutoRequest extends FormRequest
{
    /**
     * Determina se o usuário está autorizado a fazer essa requisição.
     * Deixamos true, pois o Middleware vendedor já está cuidando disso.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Regras de validação.
     */
    public function rules(): array
    {
        return [
            'nome' => ['required', 'string', 'max:255'],
            'categoria' => ['required', 'string', 'max:255'],
            'garantia_meses' => ['required', 'integer', 'min:0', 'max:24'], // Se colocar 48, vai dar erro!
            'preco' => ['required', 'numeric', 'gt:0'], // gt:0 significa "maior que zero". Se colocar 0, dá erro!
            'estoque' => ['required', 'integer', 'min:0'],
        ];
    }

    /**
     * (Opcional) Customizando as mensagens de erro em português.
     */
    public function messages(): array
    {
        return [
            'garantia_meses.max' => 'A garantia não pode ser maior que 24 meses.',
            'preco.gt' => 'O preço deve ser maior que zero.',
            'required' => 'O campo :attribute é obrigatório.',
        ];
    }
}