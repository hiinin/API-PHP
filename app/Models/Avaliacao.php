<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model: Avaliacao
 *
 * Representa a tabela `avaliacao`.
 * Conecta um `Usuario` a um `Livro` atribuindo uma `nota` (1 a 5) e uma `descricao` opcional.
 */
class Avaliacao extends Model
{
    use HasFactory;

    protected $table = 'avaliacao';

    public const CREATED_AT = 'criado_em';
    public const UPDATED_AT = 'atualizado_em';

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'usuario_id',
        'livro_id',
        'nota',
        'descricao',
    ];

    /**
     * Converte `nota` sempre para inteiro ao serializar para JSON.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'nota' => 'integer',
        ];
    }

    /**
     * Relacionamento N:1 (A Avaliação pertence a um Usuário).
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    /**
     * Relacionamento N:1 (A Avaliação pertence a um Livro).
     */
    public function livro(): BelongsTo
    {
        return $this->belongsTo(Livro::class, 'livro_id');
    }
}
