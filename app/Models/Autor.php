<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Model: Autor
 *
 * Representa a tabela `autor`.
 * Relaciona-se com `Livro` através da tabela pivô `livro_autor` (Relação N:M).
 */
class Autor extends Model
{
    use HasFactory;

    protected $table = 'autor';

    public const CREATED_AT = 'criado_em';
    public const UPDATED_AT = 'atualizado_em';

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'nome',
        'data_nascimento',
        'biografia',
    ];

    /**
     * Relacionamento N:M (Um Autor pode ter vários Livros).
     */
    public function livros(): BelongsToMany
    {
        return $this->belongsToMany(
            Livro::class,
            'livro_autor',
            'autor_id',
            'livro_id'
        )->using(LivroAutor::class)
         ->withTimestamps(self::CREATED_AT, self::UPDATED_AT);
    }
}
