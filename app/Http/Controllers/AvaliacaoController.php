<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\AvaliacaoRequest;
use App\Services\AvaliacaoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Controller: AvaliacaoController
 *
 * Gerencia os endpoints REST da entidade `Avaliacao` (`/avaliacoes`).
 */
class AvaliacaoController extends Controller
{
    public function __construct(
        private readonly AvaliacaoService $avaliacaoService
    ) {}

    /**
     * GET /avaliacoes
     * Suporta filtros opcionais: `?usuario_id={int}`, `?livro_id={int}` e `?nota={int}`.
     */
    public function index(Request $request): JsonResponse
    {
        $filtros = $request->only(['usuario_id', 'livro_id', 'nota']);
        $perPage = (int) $request->query('per_page', 15);
        $page = (int) $request->query('page', 1);

        $resultado = $this->avaliacaoService->listar(
            $filtros,
            $perPage > 0 ? $perPage : 15,
            $page > 0 ? $page : 1
        );

        return response()->json($resultado, Response::HTTP_OK);
    }

    /**
     * GET /avaliacoes/{id}
     */
    public function show(int $id): JsonResponse
    {
        $avaliacao = $this->avaliacaoService->obterPorId($id);

        return response()->json($avaliacao, Response::HTTP_OK);
    }

    /**
     * POST /avaliacoes/{id?}
     */
    public function save(AvaliacaoRequest $request, ?int $id = null): JsonResponse
    {
        $avaliacao = $this->avaliacaoService->salvar($request->validated(), $id);

        return response()->json($avaliacao, Response::HTTP_OK);
    }

    /**
     * DELETE /avaliacoes/{id}
     */
    public function destroy(int $id): JsonResponse
    {
        $totalDeletados = $this->avaliacaoService->deletar($id);

        return response()->json([
            'total_deletados' => $totalDeletados,
        ], Response::HTTP_OK);
    }
}
