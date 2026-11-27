<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\EditoraRequest;
use App\Services\EditoraService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Controller: EditoraController
 *
 * CAMADA CONTROLLER (Arquitetura 3 Camadas: Controller <=> Service <=> Model)
 *
 * O Controller apenas:
 * 1. Recebe a requisição HTTP (já autenticada pelo Middleware e validada pelo FormRequest).
 * 2. Chama o método correspondente na camada `Service`.
 * 3. Retorna a resposta padronizada em JSON com Status HTTP 200 OK (conforme item 5).
 */
class EditoraController extends Controller
{
    public function __construct(
        private readonly EditoraService $editoraService
    ) {}

    /**
     * GET /editoras
     * Lista registros paginados, ordenados por `nome` crescente, com busca `?search=`.
     */
    public function index(Request $request): JsonResponse
    {
        $search = $request->query('search');
        $perPage = (int) $request->query('per_page', 15);
        $page = (int) $request->query('page', 1);

        $resultado = $this->editoraService->listar(
            is_string($search) ? $search : null,
            $perPage > 0 ? $perPage : 15,
            $page > 0 ? $page : 1
        );

        return response()->json($resultado, Response::HTTP_OK);
    }

    /**
     * GET /editoras/{id}
     * Obtém registro por ID ou retorna HTTP 404.
     */
    public function show(int $id): JsonResponse
    {
        $editora = $this->editoraService->obterPorId($id);

        return response()->json($editora, Response::HTTP_OK);
    }

    /**
     * POST /editoras/{id?}
     * Cria ou edita (se informado ID) um registro. Retorna os dados salvos + ID com HTTP 200 OK.
     */
    public function save(EditoraRequest $request, ?int $id = null): JsonResponse
    {
        $editora = $this->editoraService->salvar($request->validated(), $id);

        return response()->json($editora, Response::HTTP_OK);
    }

    /**
     * DELETE /editoras/{id}
     * Deleta fisicamente o registro e retorna o total de registros deletados.
     */
    public function destroy(int $id): JsonResponse
    {
        $totalDeletados = $this->editoraService->deletar($id);

        return response()->json([
            'total_deletados' => $totalDeletados,
        ], Response::HTTP_OK);
    }
}
