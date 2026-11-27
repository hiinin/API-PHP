<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model: Usuario
 *
 * Representa a tabela `usuario`.
 *
 * REGRA CRÍTICA (Item 6.4 do Edital):
 * "JAMAIS expor o campo senha."
 * Para garantir que a senha nunca apareça quando o Model for serializado para JSON
 * (seja em listagens, consultas individuais, criações ou relacionamentos de avaliação),
 * adicionamos `'senha'` no array `$hidden`.
 */
class Usuario extends Model
{
    use HasFactory;

    protected $table = 'usuario';

    public const CREATED_AT = 'criado_em';
    public const UPDATED_AT = 'atualizado_em';

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'nome',
        'email',
        'senha',
    ];

    /**
     * Oculta atributos sensíveis automaticamente ao converter o Model para Array ou JSON.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'senha',
    ];

    /**
     * Relacionamento 1:N (Um Usuário pode fazer várias Avaliações).
     */
    public function avaliacoes(): HasMany
    {
        return $this->hasMany(Avaliacao::class, 'usuario_id');
    }
}
