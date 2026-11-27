<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\LivroAutoresRequest;
use App\Http\Requests\LivroRequest;
use App\Services\LivroService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Controller: LivroController
 *
 * Gerencia os endpoints REST da entidade `Livro` (`/livros`), incluindo o vínculo
 * e desvínculo em lote de autores (`POST /livros/{id}/autores` e `DELETE /livros/{id}/autores`).
 */
class LivroController extends Controller
{
    public function __construct(
        private readonly LivroService $livroService
    ) {}

    /**
     * GET /livros
     */
    public function index(Request $request): JsonResponse
    {
        $search = $request->query('search');
        $perPage = (int) $request->query('per_page', 15);
        $page = (int) $request->query('page', 1);

        $resultado = $this->livroService->listar(
            is_string($search) ? $search : null,
            $perPage > 0 ? $perPage : 15,
            $page > 0 ? $page : 1
        );

        return response()->json($resultado, Response::HTTP_OK);
    }

    /**
     * GET /livros/{id}
     */
    public function show(int $id): JsonResponse
    {
        $livro = $this->livroService->obterPorId($id);

        return response()->json($livro, Response::HTTP_OK);
    }

    /**
     * POST /livros/{id?}
     */
    public function save(LivroRequest $request, ?int $id = null): JsonResponse
    {
        $livro = $this->livroService->salvar($request->validated(), $id);

        return response()->json($livro, Response::HTTP_OK);
    }

    /**
     * DELETE /livros/{id}
     */
    public function destroy(int $id): JsonResponse
    {
        $totalDeletados = $this->livroService->deletar($id);

        return response()->json([
            'total_deletados' => $totalDeletados,
        ], Response::HTTP_OK);
    }

    /**
     * POST /livros/{id}/autores
     * Vincula autores em lote a um livro (`{"autores": [1, 2]}`).
     */
    public function vincularAutores(LivroAutoresRequest $request, int $id): JsonResponse
    {
        /** @var array<int, int> $autores */
        $autores = $request->validated('autores');

        $livro = $this->livroService->vincularAutores($id, $autores);

        return response()->json($livro, Response::HTTP_OK);
    }

    /**
     * DELETE /livros/{id}/autores
     * Desvincula autores em lote de um livro (`{"autores": [1, 2]}`).
     */
    public function desvincularAutores(LivroAutoresRequest $request, int $id): JsonResponse
    {
        /** @var array<int, int> $autores */
        $autores = $request->validated('autores');

        $livro = $this->livroService->desvincularAutores($id, $autores);

        return response()->json($livro, Response::HTTP_OK);
    }
}
