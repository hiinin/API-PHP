<?php

declare(strict_types=1);

namespace App\Http\Requests;

/**
 * Validação para vínculo e desvínculo em lote de autores em um livro:
 * - `POST /livros/{id}/autores`
 * - `DELETE /livros/{id}/autores`
 *
 * Payload esperado: `{"autores": [1, 2]}`
 */
class LivroAutoresRequest extends ApiFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'autores' => ['required', 'array', 'min:1'],
            'autores.*' => ['required', 'integer', 'distinct', 'exists:autor,id'],
        ];
    }
}
