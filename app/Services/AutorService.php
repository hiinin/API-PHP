<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Autor;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

/**
 * Service: AutorService
 *
 * Responsável pelas regras de negócio e persistência da entidade `Autor`.
 */
class AutorService
{
    /**
     * Lista autores paginados, ordenados por `nome` crescente, com busca opcional `?search=`.
     */
    public function listar(?string $search = null, int $perPage = 15, int $page = 1): LengthAwarePaginator
    {
        $query = Autor::query()->orderBy('nome', 'asc');

        if ($search !== null && $search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('nome', 'like', "%{$search}%")
                  ->orWhere('biografia', 'like', "%{$search}%");
            });
        }

        return $query->paginate(perPage: $perPage, page: $page);
    }

    /**
     * Busca um autor pelo ID ou lança ModelNotFoundException (HTTP 404).
     */
    public function obterPorId(int $id): Autor
    {
        return Autor::query()->findOrFail($id);
    }

    /**
     * Cria ou atualiza um autor dentro de uma Transaction.
     *
     * @param array<string, mixed> $dados
     */
    public function salvar(array $dados, ?int $id = null): Autor
    {
        return DB::transaction(function () use ($dados, $id): Autor {
            if ($id !== null) {
                $autor = $this->obterPorId($id);
                $autor->update($dados);

                return $autor->fresh();
            }

            return Autor::query()->create($dados);
        });
    }

    /**
     * Exclui fisicamente um autor pelo ID e retorna o total de registros deletados.
     */
    public function deletar(int $id): int
    {
        return DB::transaction(function () use ($id): int {
            $autor = $this->obterPorId($id);

            return $autor->delete() ? 1 : 0;
        });
    }
}
