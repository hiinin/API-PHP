<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: Tabela 'avaliacao'
 *
 * Guarda as avaliações (nota de 1 a 5 e descrição opcional) feitas por um Usuário sobre um Livro.
 * Possui chaves estrangeiras obrigatórias para `usuario` e `livro`.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('avaliacao', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('usuario_id')
                ->constrained('usuario')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->foreignId('livro_id')
                ->constrained('livro')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->unsignedTinyInteger('nota'); // Intervalo de 1 a 5
            $table->text('descricao')->nullable(); // Opcional
            $table->timestamp('criado_em')->nullable();
            $table->timestamp('atualizado_em')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('avaliacao');
    }
};
