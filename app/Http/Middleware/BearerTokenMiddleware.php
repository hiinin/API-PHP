<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware: BearerTokenMiddleware
 *
 * O QUE É UM MIDDLEWARE?
 * Um Middleware funciona como um "porteiro" (filtro) HTTP. Antes que a requisição chegue
 * ao Controller, ela passa por aqui.
 *
 * REQUISITO 5 DO EDITAL:
 * "Implementar Middleware para exigir o cabeçalho `Authorization: Bearer token-123`.
 * Caso incorreto ou ausente, retornar HTTP 401 Unauthorized."
 * Além disso, forçamos o header `Accept: application/json` para garantir que o Laravel
 * sempre responda em formato JSON.
 */
class BearerTokenMiddleware
{
    private const EXPECTED_HEADER = 'Bearer token-123';

    public function handle(Request $request, Closure $next): Response
    {
        // Garante que qualquer resposta ou exceção na pipeline seja tratada como JSON
        $request->headers->set('Accept', 'application/json');

        $authHeader = $request->header('Authorization');

        if ($authHeader !== self::EXPECTED_HEADER) {
            return new JsonResponse([
                'erro' => 'Não autorizado. Informe o cabeçalho Authorization: Bearer token-123.',
            ], Response::HTTP_UNAUTHORIZED);
        }

        return $next($request);
    }
}
