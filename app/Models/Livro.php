<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model: Livro
 *
 * Representa a tabela `livro`.
 * Possui relacionamentos com:
 * - `Editora` (BelongsTo / Pertence a uma editora)
 * - `Autor` (BelongsToMany / Pertence a muitos autores via `livro_autor`)
 * - `Avaliacao` (HasMany / Possui várias avaliações)
 */
class Livro extends Model
{
    use HasFactory;

    protected $table = 'livro';

    public const CREATED_AT = 'criado_em';
    public const UPDATED_AT = 'atualizado_em';

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'editora_id',
        'titulo',
        'data_publicacao',
        'sinopse',
    ];

    /**
     * Relacionamento N:1 (O Livro pertence a uma Editora).
     */
    public function editora(): BelongsTo
    {
        return $this->belongsTo(Editora::class, 'editora_id');
    }

    /**
     * Relacionamento N:M (O Livro pode ter múltiplos Autores).
     */
    public function autores(): BelongsToMany
    {
        return $this->belongsToMany(
            Autor::class,
            'livro_autor',
            'livro_id',
            'autor_id'
        )->using(LivroAutor::class)
         ->withTimestamps(self::CREATED_AT, self::UPDATED_AT);
    }

    /**
     * Relacionamento 1:N (O Livro pode receber várias Avaliações).
     */
    public function avaliacoes(): HasMany
    {
        return $this->hasMany(Avaliacao::class, 'livro_id');
    }
}
