<?php

namespace App\Models;

use App\Policies\CategoriaPolicy;
use Database\Factories\CategoriaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[UsePolicy(CategoriaPolicy::class)]
#[Table('categorias')]
#[Fillable(['modalidade_id', 'nome', 'por_equipe'])]
class Categoria extends Model
{
    /** @use HasFactory<CategoriaFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'por_equipe' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<Modalidade, $this>
     */
    public function modalidade(): BelongsTo
    {
        return $this->belongsTo(Modalidade::class, 'modalidade_id');
    }

    /**
     * @return HasMany<EventoCategoria, $this>
     */
    public function eventosCategorias(): HasMany
    {
        return $this->hasMany(EventoCategoria::class, 'categoria_id');
    }
}
