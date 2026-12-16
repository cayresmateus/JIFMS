<?php

namespace App\Models;

use App\Policies\GrupoPolicy;
use Database\Factories\GrupoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[UsePolicy(GrupoPolicy::class)]
#[Table('grupos')]
#[Fillable(['fase_id', 'evento_categoria_id', 'nome'])]
class Grupo extends Model
{
    /** @use HasFactory<GrupoFactory> */
    use HasFactory;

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
     * @return HasMany<GrupoCompetidor, $this>
     */
    public function participacoes(): HasMany
    {
        return $this->hasMany(GrupoCompetidor::class, 'grupo_id');
    }

    /**
     * @return HasMany<Confronto, $this>
     */
    public function confrontos(): HasMany
    {
        return $this->hasMany(Confronto::class, 'grupo_id');
    }
}
