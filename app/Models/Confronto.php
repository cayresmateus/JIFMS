<?php

namespace App\Models;

use App\Enums\StatusConfronto;
use App\Policies\ConfrontoPolicy;
use Database\Factories\ConfrontoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[UsePolicy(ConfrontoPolicy::class)]
#[Table('confrontos')]
#[Fillable([
    'fase_id',
    'evento_categoria_id',
    'grupo_id',
    'numero_rodada',
    'data_hora_prevista',
    'data_hora_inicio',
    'data_hora_fim',
    'local_disputa',
    'status',
    'observacoes_sumula',
])]
class Confronto extends Model
{
    /** @use HasFactory<ConfrontoFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'numero_rodada' => 'integer',
            'data_hora_prevista' => 'immutable_datetime',
            'data_hora_inicio' => 'immutable_datetime',
            'data_hora_fim' => 'immutable_datetime',
            'status' => StatusConfronto::class,
        ];
    }

    /**
     * @return BelongsTo<FaseCompeticao, $this>
     */
    public function fase(): BelongsTo
    {
        return $this->belongsTo(FaseCompeticao::class, 'fase_id');
    }

    /**
     * @return BelongsTo<EventoCategoria, $this>
     */
    public function eventoCategoria(): BelongsTo
    {
        return $this->belongsTo(EventoCategoria::class, 'evento_categoria_id');
    }

    /**
     * @return BelongsTo<Grupo, $this>
     */
    public function grupo(): BelongsTo
    {
        return $this->belongsTo(Grupo::class, 'grupo_id');
    }

    /**
     * @return HasMany<ConfrontoCompetidor, $this>
     */
    public function resultados(): HasMany
    {
        return $this->hasMany(ConfrontoCompetidor::class, 'confronto_id');
    }

    /**
     * @return HasMany<Ocorrencia, $this>
     */
    public function ocorrencias(): HasMany
    {
        return $this->hasMany(Ocorrencia::class, 'confronto_id');
    }
}
