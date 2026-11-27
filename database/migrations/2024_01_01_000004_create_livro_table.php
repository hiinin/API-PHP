<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: Tabela 'livro'
 *
 * Representa os livros da biblioteca.
 * Possui chave estrangeira obrigatória (`editora_id`) apontando para `editora(id)`,
 * garantindo a integridade referencial no banco de dados.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('livro', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('editora_id')
                ->constrained('editora')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->string('titulo');
            $table->date('data_publicacao');
            $table->text('sinopse')->nullable(); // Opcional
            $table->timestamp('criado_em')->nullable();
            $table->timestamp('atualizado_em')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('livro');
    }
};
