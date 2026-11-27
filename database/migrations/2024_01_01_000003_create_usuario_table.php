<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: Tabela 'usuario'
 *
 * Armazena os frequentadores da biblioteca que podem realizar avaliações.
 * - `email`: único no banco de dados (`unique()`).
 * - `senha`: texto simples (de 6 a 20 caracteres validado no FormRequest), sem hash conforme regra 6.4.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('usuario', function (Blueprint $table): void {
            $table->id();
            $table->string('nome');
            $table->string('email')->unique();
            $table->string('senha', 20);
            $table->timestamp('criado_em')->nullable();
            $table->timestamp('atualizado_em')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('usuario');
    }
};
