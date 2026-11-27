<?php

declare(strict_types=1);

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        api: __DIR__.'/../routes/api.php',
        apiPrefix: '',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Garante que qualquer rota ou Model não encontrado retorne HTTP 404 em JSON limpo
        $exceptions->render(function (ModelNotFoundException|NotFoundHttpException $e): JsonResponse {
            return new JsonResponse([
                'erro' => 'Registro ou rota não encontrada.',
            ], Response::HTTP_NOT_FOUND);
        });

        // Garante que ValidationException (inclusive lançadas na camada Service) retorne HTTP 422 em JSON
        $exceptions->render(function (ValidationException $e): JsonResponse {
            return new JsonResponse([
                'mensagem' => 'Os dados informados são inválidos.',
                'erros' => $e->errors(),
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        });
    })->create();
