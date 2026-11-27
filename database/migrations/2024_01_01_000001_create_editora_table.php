<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: Tabela 'editora'
 *
 * POR QUE USAR MIGRATIONS?
 * As migrations funcionam como um controle de versão (tipo o Git) para o banco de dados.
 * Qualquer desenvolvedor que baixar o projeto e rodar `php artisan migrate` terá
 * exatamente a mesma estrutura de tabelas, colunas e chaves estrangeiras.
 */
return new class extends Migration
{
    /**
     * Cria a tabela 'editora' no banco de dados.
     */
    public function up(): void
    {
        Schema::create('editora', function (Blueprint $table): void {
            $table->id();
            $table->string('nome');
            $table->text('descricao')->nullable(); // Opcional conforme especificação
            $table->timestamp('criado_em')->nullable();
            $table->timestamp('atualizado_em')->nullable();
        });
    }

    /**
     * Reverte a criação da tabela (rollback).
     */
    public function down(): void
    {
        Schema::dropIfExists('editora');
    }
};
