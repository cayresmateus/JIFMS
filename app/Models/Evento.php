<?php

namespace App\Models;

use App\Enums\EtapaEvento;
use App\Policies\EventoPolicy;
use Database\Factories\EventoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[UsePolicy(EventoPolicy::class)]
#[Table('eventos')]
#[Fillable([
    'nome',
    'ano',
    'etapa',
    'campus_sede_id',
    'data_inicio_evento',
    'data_fim_evento',
    'data_inicio_inscricao',
    'data_fim_inscricao',
    'data_limite_realocacao',
    'ano_nascimento_minimo',
    'limite_cat_individual',
    'limite_cat_coletiva',
    'limite_atletas_delegacao',
    'min_servidores_delegacao',
    'prazo_max_boletim_dias',
])]
class Evento extends Model
{
    /** @use HasFactory<EventoFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'ano' => 'integer',
            'etapa' => EtapaEvento::class,
            'data_inicio_evento' => 'immutable_date',
            'data_fim_evento' => 'immutable_date',
            'data_inicio_inscricao' => 'immutable_datetime',
            'data_fim_inscricao' => 'immutable_datetime',
            'data_limite_realocacao' => 'immutable_datetime',
            'ano_nascimento_minimo' => 'integer',
            'limite_cat_individual' => 'integer',
            'limite_cat_coletiva' => 'integer',
            'limite_atletas_delegacao' => 'integer',
            'min_servidores_delegacao' => 'integer',
            'prazo_max_boletim_dias' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Campus, $this>
     */
    public function campusSede(): BelongsTo
    {
        return $this->belongsTo(Campus::class, 'campus_sede_id');
    }

    /**
     * @return HasMany<ComissaoOrganizadora, $this>
     */
    public function membrosComissao(): HasMany
    {
        return $this->hasMany(ComissaoOrganizadora::class, 'evento_id');
    }

    /**
     * @return HasMany<Delegacao, $this>
     */
    public function delegacoes(): HasMany
    {
        return $this->hasMany(Delegacao::class, 'evento_id');
    }

    /**
     * @return HasMany<EventoCategoria, $this>
     */
    public function eventosCategorias(): HasMany
    {
        return $this->hasMany(EventoCategoria::class, 'evento_id');
    }

    /**
     * @return HasMany<Ocorrencia, $this>
     */
    public function ocorrencias(): HasMany
    {
        return $this->hasMany(Ocorrencia::class, 'evento_id');
    }
}
