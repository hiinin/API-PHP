<?php

declare(strict_types=1);

namespace App\Http\Requests;

/**
 * Validação de entrada para criação ou edição de Livro (`POST /livros/{id?}`).
 *
 * Permite informar opcionalmente um array `autores` com os IDs dos autores a serem vinculados.
 */
class LivroRequest extends ApiFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'editora_id' => ['required', 'integer', 'exists:editora,id'],
            'titulo' => ['required', 'string', 'max:255'],
            'data_publicacao' => ['required', 'date'],
            'sinopse' => ['nullable', 'string'],
            'autores' => ['sometimes', 'array'],
            'autores.*' => ['integer', 'distinct', 'exists:autor,id'],
        ];
    }
}
