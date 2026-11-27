<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Autor;
use App\Models\Avaliacao;
use App\Models\Editora;
use App\Models\Livro;
use App\Models\Usuario;
use Illuminate\Database\Seeder;

/**
 * Seeder Principal: DatabaseSeeder
 *
 * Popula o banco de dados `biblioteca` com registros iniciais de exemplo
 * para facilitar o estudo e os testes imediatos no Postman/Insomnia/cURL.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $editora = Editora::query()->create([
            'nome' => 'Companhia das Letras',
            'descricao' => 'Editora brasileira de literatura e não-ficção.',
        ]);

        $autor1 = Autor::query()->create([
            'nome' => 'Machado de Assis',
            'data_nascimento' => '1839-06-21',
            'biografia' => 'Um dos maiores escritores da literatura brasileira.',
        ]);

        $autor2 = Autor::query()->create([
            'nome' => 'Clarice Lispector',
            'data_nascimento' => '1920-12-10',
            'biografia' => 'Autora de romances, contos e ensaios aclamados.',
        ]);

        $livro = Livro::query()->create([
            'editora_id' => $editora->id,
            'titulo' => 'Dom Casmurro',
            'data_publicacao' => '1899-01-01',
            'sinopse' => 'Romance clássico narrado por Bento Santiago (Bentinho).',
        ]);

        $livro->autores()->sync([$autor1->id, $autor2->id]);

        $usuario = Usuario::query()->create([
            'nome' => 'Leitor Exemplo',
            'email' => 'leitor@biblioteca.api',
            'senha' => 'senha123',
        ]);

        Avaliacao::query()->create([
            'usuario_id' => $usuario->id,
            'livro_id' => $livro->id,
            'nota' => 5,
            'descricao' => 'Obra-prima indispensável!',
        ]);
    }
}
