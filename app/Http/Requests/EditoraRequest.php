<?php

declare(strict_types=1);

namespace App\Http\Requests;

/**
 * Validação de entrada para criação ou edição de Editora (`POST /editoras/{id?}`).
 */
class EditoraRequest extends ApiFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'nome' => ['required', 'string', 'max:255'],
            'descricao' => ['nullable', 'string'],
        ];
    }
}
