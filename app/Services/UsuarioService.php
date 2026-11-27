<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Usuario;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

/**
 * Service: UsuarioService
 *
 * Responsável pelas regras de negócio da entidade `Usuario`.
 * Nota: O campo `senha` é armazenado sem hash conforme item 6.4 da especificação,
 * e é ocultado automaticamente em todas as respostas JSON através da propriedade `$hidden` no Model.
 */
class UsuarioService
{
    /**
     * Lista usuários paginados, ordenados por `nome` crescente, com busca opcional `?search=`.
     */
    public function listar(?string $search = null, int $perPage = 15, int $page = 1): LengthAwarePaginator
    {
        $query = Usuario::query()->orderBy('nome', 'asc');

        if ($search !== null && $search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('nome', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        return $query->paginate(perPage: $perPage, page: $page);
    }

    /**
     * Busca um usuário pelo ID ou lança ModelNotFoundException (HTTP 404).
     */
    public function obterPorId(int $id): Usuario
    {
        return Usuario::query()->findOrFail($id);
    }

    /**
     * Cria ou atualiza um usuário dentro de uma Transaction.
     *
     * @param array<string, mixed> $dados
     */
    public function salvar(array $dados, ?int $id = null): Usuario
    {
        return DB::transaction(function () use ($dados, $id): Usuario {
            if ($id !== null) {
                $usuario = $this->obterPorId($id);
                $usuario->update($dados);

                return $usuario->fresh();
            }

            return Usuario::query()->create($dados);
        });
    }

    /**
     * Exclui fisicamente um usuário pelo ID e retorna o total de registros deletados.
     */
    public function deletar(int $id): int
    {
        return DB::transaction(function () use ($id): int {
            $usuario = $this->obterPorId($id);

            return $usuario->delete() ? 1 : 0;
        });
    }
}
