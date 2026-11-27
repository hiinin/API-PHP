<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * Model Pivô: LivroAutor
 *
 * Representa a tabela associativa `livro_autor` que une `livro` e `autor` (N:M).
 * Estende `Pivot` do Eloquent e mantém os timestamps personalizados `criado_em` e `atualizado_em`.
 */
class LivroAutor extends Pivot
{
    protected $table = 'livro_autor';

    public $incrementing = true;

    public const CREATED_AT = 'criado_em';
    public const UPDATED_AT = 'atualizado_em';

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'livro_id',
        'autor_id',
    ];

    public function livro(): BelongsTo
    {
        return $this->belongsTo(Livro::class, 'livro_id');
    }

    public function autor(): BelongsTo
    {
        return $this->belongsTo(Autor::class, 'autor_id');
    }
}
