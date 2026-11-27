<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\AutorRequest;
use App\Services\AutorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Controller: AutorController
 *
 * Gerencia os endpoints REST da entidade `Autor` (`/autores`).
 */
class AutorController extends Controller
{
    public function __construct(
        private readonly AutorService $autorService
    ) {}

    /**
     * GET /autores
     */
    public function index(Request $request): JsonResponse
    {
        $search = $request->query('search');
        $perPage = (int) $request->query('per_page', 15);
        $page = (int) $request->query('page', 1);

        $resultado = $this->autorService->listar(
            is_string($search) ? $search : null,
            $perPage > 0 ? $perPage : 15,
            $page > 0 ? $page : 1
        );

        return response()->json($resultado, Response::HTTP_OK);
    }

    /**
     * GET /autores/{id}
     */
    public function show(int $id): JsonResponse
    {
        $autor = $this->autorService->obterPorId($id);

        return response()->json($autor, Response::HTTP_OK);
    }

    /**
     * POST /autores/{id?}
     */
    public function save(AutorRequest $request, ?int $id = null): JsonResponse
    {
        $autor = $this->autorService->salvar($request->validated(), $id);

        return response()->json($autor, Response::HTTP_OK);
    }

    /**
     * DELETE /autores/{id}
     */
    public function destroy(int $id): JsonResponse
    {
        $totalDeletados = $this->autorService->deletar($id);

        return response()->json([
            'total_deletados' => $totalDeletados,
        ], Response::HTTP_OK);
    }
}
