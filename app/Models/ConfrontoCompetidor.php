<?php

namespace App\Models;

use App\Policies\ConfrontoCompetidorPolicy;
use Database\Factories\ConfrontoCompetidorFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[UsePolicy(ConfrontoCompetidorPolicy::class)]
#[Table('confrontos_competidores')]
#[Fillable([
    'confronto_id',
    'evento_categoria_id',
    'competidor_id',
    'placar',
    'parciais_json',
    'wo',
    'vencedor',
    'ordem_posicao',
])]
class ConfrontoCompetidor extends Model
{
    /** @use HasFactory<ConfrontoCompetidorFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'placar' => 'decimal:2',
            'parciais_json' => 'array',
            'wo' => 'boolean',
            'vencedor' => 'boolean',
            'ordem_posicao' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Confronto, $this>
     */
    public function confronto(): BelongsTo
    {
        return $this->belongsTo(Confronto::class, 'confronto_id');
    }

    /**
     * @return BelongsTo<EventoCategoria, $this>
     */
    public function eventoCategoria(): BelongsTo
    {
        return $this->belongsTo(EventoCategoria::class, 'evento_categoria_id');
    }

    /**
     * @return BelongsTo<Competidor, $this>
     */
    public function competidor(): BelongsTo
    {
        return $this->belongsTo(Competidor::class, 'competidor_id');
    }
}
