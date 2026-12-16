<?php

namespace App\Models;

use App\Policies\CompetidorPolicy;
use Database\Factories\CompetidorFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[UsePolicy(CompetidorPolicy::class)]
#[Table('competidores')]
#[Fillable([
    'delegacao_categoria_id',
    'delegacao_id',
    'evento_categoria_id',
    'nome_exibicao',
    'colocacao_final',
    'desclassificado',
])]
class Competidor extends Model
{
    /** @use HasFactory<CompetidorFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'colocacao_final' => 'integer',
            'desclassificado' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<DelegacaoCategoria, $this>
     */
    public function delegacaoCategoria(): BelongsTo
    {
        return $this->belongsTo(DelegacaoCategoria::class, 'delegacao_categoria_id');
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
     * @return HasMany<PessoaCompetidor, $this>
     */
    public function integrantes(): HasMany
    {
        return $this->hasMany(PessoaCompetidor::class, 'competidor_id');
    }

    /**
     * @return HasMany<GrupoCompetidor, $this>
     */
    public function participacoesGrupos(): HasMany
    {
        return $this->hasMany(GrupoCompetidor::class, 'competidor_id');
    }

    /**
     * @return HasMany<ConfrontoCompetidor, $this>
     */
    public function resultadosConfrontos(): HasMany
    {
        return $this->hasMany(ConfrontoCompetidor::class, 'competidor_id');
    }

    /**
     * @return HasMany<Ocorrencia, $this>
     */
    public function ocorrencias(): HasMany
    {
        return $this->hasMany(Ocorrencia::class, 'competidor_id');
    }
}
