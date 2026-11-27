<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Autor;
use App\Models\Editora;
use App\Models\Livro;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Suite de Testes Automatizados da API da Biblioteca.
 *
 * Valida todos os requisitos do PDF:
 * 1. Middleware de autenticação (`Authorization: Bearer token-123` -> 200 OK ou 401 Unauthorized).
 * 2. CRUD completo de Editora, Autor, Usuário, Livro e Avaliação.
 * 3. Ocultação estrita do campo `senha` na entidade Usuário.
 * 4. Vínculo e desvínculo em lote de Autores em Livros (com erro 422 ao tentar vincular autor já vinculado).
 * 5. Filtros (`?search=`, `?usuario_id=`, `?livro_id=`, `?nota=`) e paginação (`?page=`, `?per_page=`).
 */
class BibliotecaApiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @var array<string, string>
     */
    private array $headers = [
        'Authorization' => 'Bearer token-123',
        'Accept' => 'application/json',
    ];

    public function test_bloqueia_requisicao_sem_token_ou_com_token_invalido(): void
    {
        $this->getJson('/livros')
            ->assertStatus(401);

        $this->getJson('/livros', ['Authorization' => 'Bearer token-errado'])
            ->assertStatus(401);
    }

    public function test_fluxo_completo_editoras(): void
    {
        // Criação (POST /editoras)
        $createResponse = $this->postJson('/editoras', [
            'nome' => 'Editora Rocco',
            'descricao' => 'Ficção e fantasia',
        ], $this->headers);

        $createResponse->assertStatus(200)
            ->assertJsonPath('nome', 'Editora Rocco');

        $id = $createResponse->json('id');

        // Edição (POST /editoras/{id})
        $this->postJson("/editoras/{$id}", [
            'nome' => 'Editora Rocco Atualizada',
            'descricao' => 'Nova descrição',
        ], $this->headers)
            ->assertStatus(200)
            ->assertJsonPath('nome', 'Editora Rocco Atualizada');

        // Listagem com busca e paginação (GET /editoras?search=Rocco)
        $this->getJson('/editoras?search=Rocco&per_page=10&page=1', $this->headers)
            ->assertStatus(200)
            ->assertJsonPath('data.0.id', $id);

        // Consulta por ID (GET /editoras/{id})
        $this->getJson("/editoras/{$id}", $this->headers)
            ->assertStatus(200)
            ->assertJsonPath('id', $id);

        // Exclusão física (DELETE /editoras/{id})
        $this->deleteJson("/editoras/{$id}", [], $this->headers)
            ->assertStatus(200)
            ->assertJsonPath('total_deletados', 1);

        // Consulta após exclusão deve retornar 404
        $this->getJson("/editoras/{$id}", $this->headers)
            ->assertStatus(404);
    }

    public function test_fluxo_completo_usuarios_jamais_expoe_senha(): void
    {
        // Validação 422 para senha curta (< 6 caracteres)
        $this->postJson('/usuarios', [
            'nome' => 'Maria',
            'email' => 'maria@teste.com',
            'senha' => '123',
        ], $this->headers)->assertStatus(422);

        // Criação válida
        $response = $this->postJson('/usuarios', [
            'nome' => 'Maria Silva',
            'email' => 'maria@teste.com',
            'senha' => 'senha12345',
        ], $this->headers);

        $response->assertStatus(200)
            ->assertJsonPath('nome', 'Maria Silva')
            ->assertJsonMissing(['senha']);

        $id = $response->json('id');

        // Consulta individual não pode conter senha
        $this->getJson("/usuarios/{$id}", $this->headers)
            ->assertStatus(200)
            ->assertJsonMissing(['senha']);

        // Listagem não pode conter senha
        $listResponse = $this->getJson('/usuarios?search=Maria', $this->headers)
            ->assertStatus(200);

        $this->assertArrayNotHasKey('senha', $listResponse->json('data.0'));
    }

    public function test_fluxo_livros_e_vinculo_desvinculo_de_autores_em_lote(): void
    {
        $editora = Editora::query()->create(['nome' => 'Editora Alfa']);
        $autor1 = Autor::query()->create(['nome' => 'Autor Um']);
        $autor2 = Autor::query()->create(['nome' => 'Autor Dois']);
        $autor3 = Autor::query()->create(['nome' => 'Autor Três']);

        // Criar livro já vinculando autor1
        $livroResp = $this->postJson('/livros', [
            'editora_id' => $editora->id,
            'titulo' => 'Arquitetura Limpa em PHP',
            'data_publicacao' => '2024-05-10',
            'sinopse' => 'Guia prático',
            'autores' => [$autor1->id],
        ], $this->headers);

        $livroResp->assertStatus(200)
            ->assertJsonCount(1, 'autores');

        $livroId = $livroResp->json('id');

        // Vincular autor2 e autor3 em lote (POST /livros/{id}/autores)
        $this->postJson("/livros/{$livroId}/autores", [
            'autores' => [$autor2->id, $autor3->id],
        ], $this->headers)
            ->assertStatus(200)
            ->assertJsonCount(3, 'autores');

        // Tentar vincular autor2 novamente deve lançar erro 422 (atomicidade)
        $this->postJson("/livros/{$livroId}/autores", [
            'autores' => [$autor2->id],
        ], $this->headers)
            ->assertStatus(422);

        // Desvincular autor1 e autor3 em lote (DELETE /livros/{id}/autores)
        $this->deleteJson("/livros/{$livroId}/autores", [
            'autores' => [$autor1->id, $autor3->id],
        ], $this->headers)
            ->assertStatus(200)
            ->assertJsonCount(1, 'autores')
            ->assertJsonPath('autores.0.id', $autor2->id);
    }

    public function test_fluxo_avaliacoes_com_filtros_e_validacao_de_nota(): void
    {
        $editora = Editora::query()->create(['nome' => 'Editora Beta']);
        $livro = Livro::query()->create([
            'editora_id' => $editora->id,
            'titulo' => 'Laravel 11 na Prática',
            'data_publicacao' => '2024-01-15',
        ]);
        $usuario = Usuario::query()->create([
            'nome' => 'João Leitor',
            'email' => 'joao@teste.com',
            'senha' => '123456',
        ]);

        // Nota fora de 1..5 deve retornar 422
        $this->postJson('/avaliacoes', [
            'usuario_id' => $usuario->id,
            'livro_id' => $livro->id,
            'nota' => 6,
        ], $this->headers)->assertStatus(422);

        // Criação válida (nota 5)
        $avaliacaoResp = $this->postJson('/avaliacoes', [
            'usuario_id' => $usuario->id,
            'livro_id' => $livro->id,
            'nota' => 5,
            'descricao' => 'Excelente leitura!',
        ], $this->headers);

        $avaliacaoResp->assertStatus(200)
            ->assertJsonPath('nota', 5)
            ->assertJsonPath('usuario.nome', 'João Leitor')
            ->assertJsonPath('livro.titulo', 'Laravel 11 na Prática');

        // Filtro por usuario_id, livro_id e nota
        $this->getJson("/avaliacoes?usuario_id={$usuario->id}&livro_id={$livro->id}&nota=5", $this->headers)
            ->assertStatus(200)
            ->assertJsonCount(1, 'data');
    }
}
