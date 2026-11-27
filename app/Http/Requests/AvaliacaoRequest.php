<?php

declare(strict_types=1);

namespace App\Http\Requests;

/**
 * Validação de entrada para criação ou edição de Avaliação (`POST /avaliacoes/{id?}`).
 *
 * Regras (Seção 4 e 6.5):
 * - `usuario_id`: deve existir na tabela `usuario`.
 * - `livro_id`: deve existir na tabela `livro`.
 * - `nota`: inteiro restrito ao intervalo de 1 a 5.
 * - `descricao`: texto opcional.
 */
class AvaliacaoRequest extends ApiFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'usuario_id' => ['required', 'integer', 'exists:usuario,id'],
            'livro_id' => ['required', 'integer', 'exists:livro,id'],
            'nota' => ['required', 'integer', 'min:1', 'max:5'],
            'descricao' => ['nullable', 'string'],
        ];
    }
}
