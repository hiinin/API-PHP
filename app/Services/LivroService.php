<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Livro;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Service: LivroService
 *
 * Responsável pelas regras de negócio da entidade `Livro` e seus relacionamentos (`Editora` e `Autores`).
 *
 * ATOMICIDADE E TRANSAÇÕES (Seção 5):
 * "Operações que envolvem alterações em múltiplas tabelas ou relacionamentos em lote
 * (ex: inserção de autores junto com livro) devem ser executadas obrigatoriamente
 * dentro de Transactions no banco de dados para garantir a atomicidade."
 *
 * Se ocorrer qualquer erro no meio da gravação do livro ou do vínculo na tabela pivô `livro_autor`,
 * o `DB::transaction()` executa um ROLLBACK automático, evitando dados órfãos ou inconsistentes.
 */
class LivroService
{
    /**
     * Lista livros paginados com Editora e Autores, ordenados por `titulo` crescente e busca `?search=`.
     */
    public function listar(?string $search = null, int $perPage = 15, int $page = 1): LengthAwarePaginator
    {
        $query = Livro::query()
            ->with(['editora', 'autores'])
            ->orderBy('titulo', 'asc');

        if ($search !== null && $search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('titulo', 'like', "%{$search}%")
                  ->orWhere('sinopse', 'like', "%{$search}%");
            });
        }

        return $query->paginate(perPage: $perPage, page: $page);
    }

    /**
     * Obtém um livro por ID carregando os relacionamentos `editora` e `autores` (ou lança 404).
     */
    public function obterPorId(int $id): Livro
    {
        return Livro::query()
            ->with(['editora', 'autores'])
            ->findOrFail($id);
    }

    /**
     * Cria ou edita um livro e sincroniza opcionalmente seus autores dentro de uma Transaction.
     *
     * @param array<string, mixed> $dados
     */
    public function salvar(array $dados, ?int $id = null): Livro
    {
        return DB::transaction(function () use ($dados, $id): Livro {
            $autoresIds = Arr::pull($dados, 'autores');

            if ($id !== null) {
                $livro = Livro::query()->findOrFail($id);
                $livro->update($dados);
            } else {
                $livro = Livro::query()->create($dados);
            }

            // Se o payload informou o array "autores", sincronizamos a tabela pivô livro_autor
            if (is_array($autoresIds)) {
                $livro->autores()->sync($autoresIds);
            }

            return $livro->load(['editora', 'autores']);
        });
    }

    /**
     * Deleta fisicamente um livro pelo ID dentro de uma Transaction.
     */
    public function deletar(int $id): int
    {
        return DB::transaction(function () use ($id): int {
            $livro = Livro::query()->findOrFail($id);
            $livro->autores()->detach();

            return $livro->delete() ? 1 : 0;
        });
    }

    /**
     * Vincula autores em lote a um livro (`POST /livros/{id}/autores`).
     * Regra 6.1: "Caso algum já esteja vinculado, lançar erro."
     * Tudo roda dentro de `DB::transaction` para garantir atomicidade.
     *
     * @param array<int, int> $autoresIds
     */
    public function vincularAutores(int $livroId, array $autoresIds): Livro
    {
        return DB::transaction(function () use ($livroId, $autoresIds): Livro {
            $livro = Livro::query()->with('autores')->findOrFail($livroId);

            // Verifica se algum dos autores informados já está vinculado a este livro
            $jaVinculados = $livro->autores()
                ->whereIn('autor.id', $autoresIds)
                ->pluck('autor.id')
                ->all();

            if (! empty($jaVinculados)) {
                $idsFormatados = implode(', ', $jaVinculados);

                throw ValidationException::withMessages([
                    'autores' => ["O(s) autor(es) de ID [{$idsFormatados}] já está(ão) vinculado(s) a este livro."],
                ]);
            }

            $livro->autores()->attach($autoresIds);

            return $livro->load(['editora', 'autores']);
        });
    }

    /**
     * Desvincula autores em lote de um livro (`DELETE /livros/{id}/autores`).
     *
     * @param array<int, int> $autoresIds
     */
    public function desvincularAutores(int $livroId, array $autoresIds): Livro
    {
        return DB::transaction(function () use ($livroId, $autoresIds): Livro {
            $livro = Livro::query()->findOrFail($livroId);

            $livro->autores()->detach($autoresIds);

            return $livro->load(['editora', 'autores']);
        });
    }
}
