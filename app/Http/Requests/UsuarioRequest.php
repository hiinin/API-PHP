<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

/**
 * Validação de entrada para criação ou edição de Usuário (`POST /usuarios/{id?}`).
 *
 * Regras da tabela `usuario` (Seção 4 e 6.4):
 * - `nome`: obrigatório.
 * - `email`: obrigatório, formato de e-mail válido e único na tabela `usuario`
 *   (ignorando o próprio ID quando estiver editando um usuário existente).
 * - `senha`: obrigatória na criação (ou quando enviada na edição), entre 6 e 20 caracteres.
 */
class UsuarioRequest extends ApiFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $id = $this->route('id');

        return [
            'nome' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('usuario', 'email')->ignore($id),
            ],
            'senha' => [
                $id ? 'sometimes' : 'required',
                'string',
                'min:6',
                'max:20',
            ],
        ];
    }
}
