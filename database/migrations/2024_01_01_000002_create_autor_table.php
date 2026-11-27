<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: Tabela 'autor'
 *
 * Representa os autores dos livros do acervo.
 * Segue a regra de nomenclatura no singular e atributos em snake_case em português.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('autor', function (Blueprint $table): void {
            $table->id();
            $table->string('nome');
            $table->date('data_nascimento')->nullable(); // Opcional
            $table->text('biografia')->nullable(); // Opcional
            $table->timestamp('criado_em')->nullable();
            $table->timestamp('atualizado_em')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('autor');
    }
};
