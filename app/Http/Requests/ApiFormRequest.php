<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Symfony\Component\HttpFoundation\Response;

/**
 * Base Class: ApiFormRequest
 *
 * POR QUE USAR FORM REQUESTS?
 * Em vez de poluir os Controllers com regras de validação (`$request->validate(...)`),
 * isolamos a validação em classes dedicadas (`FormRequest`).
 *
 * Se os dados enviados pelo cliente forem inválidos, o método `failedValidation`
 * interrompe o fluxo imediatamente e retorna HTTP 422 (Unprocessable Entity) em JSON,
 * exatamente como exigido no item 5 da avaliação.
 */
abstract class ApiFormRequest extends FormRequest
{
    /**
     * Autoriza a requisição (a autenticação já foi validada pelo BearerTokenMiddleware).
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Força retorno JSON padronizado com status 422 quando a validação falha.
     */
    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(
            response()->json([
                'mensagem' => 'Os dados informados são inválidos.',
                'erros' => $validator->errors(),
            ], Response::HTTP_UNPROCESSABLE_ENTITY)
        );
    }
}
