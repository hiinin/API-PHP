<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Avaliacao;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

/**
 * Service: AvaliacaoService
 *
 * Responsável pelas regras de negócio da entidade `Avaliacao`.
 * Suporta listagem paginada ordenada por `criado_em` decrescente e filtros opcionais
 * por `usuario_id`, `livro_id` e `nota`.
 */
class AvaliacaoService
{
    /**
     * Lista avaliações paginadas com Usuário e Livro relacionados.
     *
     * @param array<string, mixed> $filtros
     */
    public function listar(array $filtros = [], int $perPage = 15, int $page = 1): LengthAwarePaginator
    {
        $query = Avaliacao::query()
            ->with(['usuario', 'livro'])
            ->orderBy('criado_em', 'desc');

        if (! empty($filtros['usuario_id'])) {
            $query->where('usuario_id', (int) $filtros['usuario_id']);
        }

        if (! empty($filtros['livro_id'])) {
            $query->where('livro_id', (int) $filtros['livro_id']);
        }

        if (! empty($filtros['nota'])) {
            $query->where('nota', (int) $filtros['nota']);
        }

        return $query->paginate(perPage: $perPage, page: $page);
    }

    /**
     * Obtém uma avaliação pelo ID com Usuário e Livro relacionados (ou lança 404).
     */
    public function obterPorId(int $id): Avaliacao
    {
        return Avaliacao::query()
            ->with(['usuario', 'livro'])
            ->findOrFail($id);
    }

    /**
     * Cria ou atualiza uma avaliação dentro de uma Transaction.
     *
     * @param array<string, mixed> $dados
     */
    public function salvar(array $dados, ?int $id = null): Avaliacao
    {
        return DB::transaction(function () use ($dados, $id): Avaliacao {
            if ($id !== null) {
                $avaliacao = Avaliacao::query()->findOrFail($id);
                $avaliacao->update($dados);
            } else {
                $avaliacao = Avaliacao::query()->create($dados);
            }

            return $avaliacao->load(['usuario', 'livro']);
        });
    }

    /**
     * Exclui fisicamente uma avaliação pelo ID e retorna o total de registros deletados.
     */
    public function deletar(int $id): int
    {
        return DB::transaction(function () use ($id): int {
            $avaliacao = Avaliacao::query()->findOrFail($id);

            return $avaliacao->delete() ? 1 : 0;
        });
    }
}
