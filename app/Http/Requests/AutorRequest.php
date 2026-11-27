<?php

declare(strict_types=1);

namespace App\Http\Requests;

/**
 * Validação de entrada para criação ou edição de Autor (`POST /autores/{id?}`).
 */
class AutorRequest extends ApiFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'nome' => ['required', 'string', 'max:255'],
            'data_nascimento' => ['nullable', 'date'],
            'biografia' => ['nullable', 'string'],
        ];
    }
}
