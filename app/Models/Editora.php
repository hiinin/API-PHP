<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model: Editora
 *
 * CAMADA MODEL (Arquitetura 3 Camadas: Controller <=> Service <=> Model)
 * O Model no Eloquent ORM representa uma tabela do banco de dados e seus relacionamentos.
 *
 * POR QUE DEFINIR `$table`, `CREATED_AT` E `UPDATED_AT`?
 * Por padrão, o Laravel procura tabelas no plural em inglês (ex: `publishers`) e timestamps
 * `created_at` e `updated_at`. Como o requisito exige tabelas no singular e em português,
 * configuramos explicitamente essas propriedades.
 */
class Editora extends Model
{
    use HasFactory;

    protected $table = 'editora';

    public const CREATED_AT = 'criado_em';
    public const UPDATED_AT = 'atualizado_em';

    /**
     * Campos permitidos para atribuição em massa (Mass Assignment).
     * Protege contra injeção de colunas indesejadas no `create()` ou `update()`.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nome',
        'descricao',
    ];

    /**
     * Relacionamento 1:N (Uma Editora possui muitos Livros).
     */
    public function livros(): HasMany
    {
        return $this->hasMany(Livro::class, 'editora_id');
    }
}
