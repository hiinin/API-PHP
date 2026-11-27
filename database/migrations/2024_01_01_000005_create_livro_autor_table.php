<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: Tabela pivô 'livro_autor'
 *
 * POR QUE EXISTE UMA TABELA PIVÔ?
 * Um Livro pode ter vários Autores, e um Autor pode escrever vários Livros (relação N:M - Muitos para Muitos).
 * Em bancos relacionais, resolvemos isso com uma tabela associativa (pivô) que guarda os pares `livro_id` e `autor_id`.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('livro_autor', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('livro_id')
                ->constrained('livro')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->foreignId('autor_id')
                ->constrained('autor')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->timestamp('criado_em')->nullable();
            $table->timestamp('atualizado_em')->nullable();

            // Evita duplicidade do mesmo autor vinculado duas vezes ao mesmo livro no nível de banco
            $table->unique(['livro_id', 'autor_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('livro_autor');
    }
};
