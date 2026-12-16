<?php

namespace App\Models;

use App\Enums\StatusInscricao;
use App\Policies\DelegacaoCategoriaPolicy;
use Database\Factories\DelegacaoCategoriaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[UsePolicy(DelegacaoCategoriaPolicy::class)]
#[Table('delegacoes_categorias')]
#[Fillable(['evento_id', 'delegacao_id', 'evento_categoria_id', 'status', 'inscrita_em'])]
class DelegacaoCategoria extends Model
{
    /** @use HasFactory<DelegacaoCategoriaFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => StatusInscricao::class,
            'inscrita_em' => 'immutable_datetime',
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
     * @return BelongsTo<Delegacao, $this>
     */
    public function delegacao(): BelongsTo
    {
        return $this->belongsTo(Delegacao::class, 'delegacao_id');
    }

    /**
     * @return BelongsTo<EventoCategoria, $this>
     */
    public function eventoCategoria(): BelongsTo
    {
        return $this->belongsTo(EventoCategoria::class, 'evento_categoria_id');
    }

    /**
     * @return HasMany<Competidor, $this>
     */
    public function competidores(): HasMany
    {
        return $this->hasMany(Competidor::class, 'delegacao_categoria_id');
    }
}
