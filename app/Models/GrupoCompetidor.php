<?php

namespace App\Models;

use App\Policies\GrupoCompetidorPolicy;
use Database\Factories\GrupoCompetidorFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[UsePolicy(GrupoCompetidorPolicy::class)]
#[Table('grupos_competidores')]
#[Fillable(['grupo_id', 'evento_categoria_id', 'competidor_id', 'pontos', 'indice_tecnico', 'classificacao'])]
class GrupoCompetidor extends Model
{
    /** @use HasFactory<GrupoCompetidorFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'pontos' => 'decimal:2',
            'indice_tecnico' => 'decimal:4',
            'classificacao' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Grupo, $this>
     */
    public function grupo(): BelongsTo
    {
        return $this->belongsTo(Grupo::class, 'grupo_id');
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
