<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Editora;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

/**
 * Service: EditoraService
 *
 * CAMADA SERVICE (Arquitetura 3 Camadas: Controller <=> Service <=> Model)
 *
 * POR QUE USAR A CAMADA SERVICE?
 * O Controller deve ser "magro": ele apenas recebe a requisição HTTP e devolve a resposta JSON.
 * Toda a lógica de negócio, consultas, filtros, paginação e transações ficam no Service.
 * Isso deixa o código organizado, fácil de testar e reutilizável.
 */
class EditoraService
{
    /**
     * Lista editoras paginadas, ordenadas por `nome` crescente, com busca opcional `?search=`.
     */
    public function listar(?string $search = null, int $perPage = 15, int $page = 1): LengthAwarePaginator
    {
        $query = Editora::query()->orderBy('nome', 'asc');

        if ($search !== null && $search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('nome', 'like', "%{$search}%")
                  ->orWhere('descricao', 'like', "%{$search}%");
            });
        }

        return $query->paginate(perPage: $perPage, page: $page);
    }

    /**
     * Busca uma editora pelo ID ou lança ModelNotFoundException (que gera HTTP 404).
     */
    public function obterPorId(int $id): Editora
    {
        return Editora::query()->findOrFail($id);
    }

    /**
     * Cria ou atualiza (se `$id` for informado) uma editora dentro de uma Transaction.
     *
     * @param array<string, mixed> $dados
     */
    public function salvar(array $dados, ?int $id = null): Editora
    {
        return DB::transaction(function () use ($dados, $id): Editora {
            if ($id !== null) {
                $editora = $this->obterPorId($id);
                $editora->update($dados);

                return $editora->fresh();
            }

            return Editora::query()->create($dados);
        });
    }

    /**
     * Exclui fisicamente uma editora pelo ID e retorna o total de registros deletados.
     */
    public function deletar(int $id): int
    {
        return DB::transaction(function () use ($id): int {
            $editora = $this->obterPorId($id);

            return $editora->delete() ? 1 : 0;
        });
    }
}
