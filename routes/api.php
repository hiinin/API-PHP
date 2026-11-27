<?php

declare(strict_types=1);

use App\Http\Controllers\AutorController;
use App\Http\Controllers\AvaliacaoController;
use App\Http\Controllers\EditoraController;
use App\Http\Controllers\LivroController;
use App\Http\Controllers\UsuarioController;
use App\Http\Middleware\BearerTokenMiddleware;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rotas da API REST - Biblioteca
|--------------------------------------------------------------------------
|
| Todas as rotas exigem o cabeçalho `Authorization: Bearer token-123` (validado
| pelo BearerTokenMiddleware) e respondem estritamente em JSON.
| As rotas são registradas sem prefixo `/api` (ex: `GET /livros`, `GET /editoras`)
| conforme a Seção 6 da especificação técnica.
|
*/

Route::middleware([BearerTokenMiddleware::class])->group(function (): void {
    // 6.1. Entidade Livro
    Route::get('/livros', [LivroController::class, 'index']);
    Route::get('/livros/{id}', [LivroController::class, 'show'])->whereNumber('id');
    Route::post('/livros/{id?}', [LivroController::class, 'save'])->whereNumber('id');
    Route::delete('/livros/{id}', [LivroController::class, 'destroy'])->whereNumber('id');
    Route::post('/livros/{id}/autores', [LivroController::class, 'vincularAutores'])->whereNumber('id');
    Route::delete('/livros/{id}/autores', [LivroController::class, 'desvincularAutores'])->whereNumber('id');

    // 6.2. Entidade Editora
    Route::get('/editoras', [EditoraController::class, 'index']);
    Route::get('/editoras/{id}', [EditoraController::class, 'show'])->whereNumber('id');
    Route::post('/editoras/{id?}', [EditoraController::class, 'save'])->whereNumber('id');
    Route::delete('/editoras/{id}', [EditoraController::class, 'destroy'])->whereNumber('id');

    // 6.3. Entidade Autor
    Route::get('/autores', [AutorController::class, 'index']);
    Route::get('/autores/{id}', [AutorController::class, 'show'])->whereNumber('id');
    Route::post('/autores/{id?}', [AutorController::class, 'save'])->whereNumber('id');
    Route::delete('/autores/{id}', [AutorController::class, 'destroy'])->whereNumber('id');

    // 6.4. Entidade Usuário
    Route::get('/usuarios', [UsuarioController::class, 'index']);
    Route::get('/usuarios/{id}', [UsuarioController::class, 'show'])->whereNumber('id');
    Route::post('/usuarios/{id?}', [UsuarioController::class, 'save'])->whereNumber('id');
    Route::delete('/usuarios/{id}', [UsuarioController::class, 'destroy'])->whereNumber('id');

    // 6.5. Entidade Avaliação
    Route::get('/avaliacoes', [AvaliacaoController::class, 'index']);
    Route::get('/avaliacoes/{id}', [AvaliacaoController::class, 'show'])->whereNumber('id');
    Route::post('/avaliacoes/{id?}', [AvaliacaoController::class, 'save'])->whereNumber('id');
    Route::delete('/avaliacoes/{id}', [AvaliacaoController::class, 'destroy'])->whereNumber('id');
});
