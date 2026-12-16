<?php

namespace App\Models;

use App\Enums\TipoFase;
use App\Policies\FaseCompeticaoPolicy;
use Database\Factories\FaseCompeticaoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[UsePolicy(FaseCompeticaoPolicy::class)]
#[Table('fases_competicao')]
#[Fillable(['evento_categoria_id', 'nome', 'tipo', 'ordem'])]
class FaseCompeticao extends Model
{
    /** @use HasFactory<FaseCompeticaoFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tipo' => TipoFase::class,
            'ordem' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<EventoCategoria, $this>
     */
    public function eventoCategoria(): BelongsTo
    {
        return $this->belongsTo(EventoCategoria::class, 'evento_categoria_id');
    }

    /**
     * @return HasMany<Grupo, $this>
     */
    public function grupos(): HasMany
    {
        return $this->hasMany(Grupo::class, 'fase_id');
    }

    /**
     * @return HasMany<Confronto, $this>
     */
    public function confrontos(): HasMany
    {
        return $this->hasMany(Confronto::class, 'fase_id');
    }
}
