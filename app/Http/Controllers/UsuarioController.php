<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\UsuarioRequest;
use App\Services\UsuarioService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Controller: UsuarioController
 *
 * Gerencia os endpoints REST da entidade `Usuario` (`/usuarios`).
 * O campo `senha` jamais é exposto no retorno JSON graças ao atributo `$hidden` do Model `Usuario`.
 */
class UsuarioController extends Controller
{
    public function __construct(
        private readonly UsuarioService $usuarioService
    ) {}

    /**
     * GET /usuarios
     */
    public function index(Request $request): JsonResponse
    {
        $search = $request->query('search');
        $perPage = (int) $request->query('per_page', 15);
        $page = (int) $request->query('page', 1);

        $resultado = $this->usuarioService->listar(
            is_string($search) ? $search : null,
            $perPage > 0 ? $perPage : 15,
            $page > 0 ? $page : 1
        );

        return response()->json($resultado, Response::HTTP_OK);
    }

    /**
     * GET /usuarios/{id}
     */
    public function show(int $id): JsonResponse
    {
        $usuario = $this->usuarioService->obterPorId($id);

        return response()->json($usuario, Response::HTTP_OK);
    }

    /**
     * POST /usuarios/{id?}
     */
    public function save(UsuarioRequest $request, ?int $id = null): JsonResponse
    {
        $usuario = $this->usuarioService->salvar($request->validated(), $id);

        return response()->json($usuario, Response::HTTP_OK);
    }

    /**
     * DELETE /usuarios/{id}
     */
    public function destroy(int $id): JsonResponse
    {
        $totalDeletados = $this->usuarioService->deletar($id);

        return response()->json([
            'total_deletados' => $totalDeletados,
        ], Response::HTTP_OK);
    }
}
