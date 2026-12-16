<?php

namespace App\Models;

use App\Enums\GeneroNaipe;
use App\Policies\EventoCategoriaPolicy;
use Database\Factories\EventoCategoriaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[UsePolicy(EventoCategoriaPolicy::class)]
#[Table('eventos_categorias')]
#[Fillable([
    'evento_id',
    'categoria_id',
    'genero',
    'max_inscritos_delegacao',
    'min_atletas_jogo',
    'num_suplentes',
    'min_delegacoes',
    'placar_wo_vencedor',
    'placar_wo_perdedor',
])]
class EventoCategoria extends Model
{
    /** @use HasFactory<EventoCategoriaFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'genero' => GeneroNaipe::class,
            'max_inscritos_delegacao' => 'integer',
            'min_atletas_jogo' => 'integer',
            'num_suplentes' => 'integer',
            'min_delegacoes' => 'integer',
            'placar_wo_vencedor' => 'integer',
            'placar_wo_perdedor' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Evento, $this>
     */
    public function evento(): BelongsTo
    {
        return $this->belongsTo(Evento::class, 'evento_id');
    }

    /**
     * @return BelongsTo<Categoria, $this>
     */
    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    /**
     * @return HasMany<DelegacaoCategoria, $this>
     */
    public function delegacoesCategorias(): HasMany
    {
        return $this->hasMany(DelegacaoCategoria::class, 'evento_categoria_id');
    }

    /**
     * @return HasMany<Competidor, $this>
     */
    public function competidores(): HasMany
    {
        return $this->hasMany(Competidor::class, 'evento_categoria_id');
    }

    /**
     * @return HasMany<FaseCompeticao, $this>
     */
    public function fases(): HasMany
    {
        return $this->hasMany(FaseCompeticao::class, 'evento_categoria_id');
    }
}
