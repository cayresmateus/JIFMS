<?php

namespace App\Models;

use App\Enums\ModalidadeEnsino;
use App\Enums\NivelCurso;
use App\Enums\StatusInscricao;
use App\Enums\TipoParticipacaoDelegacao;
use App\Policies\PessoaDelegacaoPolicy;
use Database\Factories\PessoaDelegacaoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[UsePolicy(PessoaDelegacaoPolicy::class)]
#[Table('pessoas_delegacoes')]
#[Fillable([
    'delegacao_id',
    'pessoa_id',
    'tipo_participacao',
    'status_inscricao',
    'cracha_liberado',
    'matricula',
    'curso',
    'nivel_curso',
    'modalidade_ensino',
    'periodo_semestre',
    'matricula_ativa',
    'percentual_frequencia',
    'siape',
    'projeto_vinculo',
    'inscrito_em',
])]
class PessoaDelegacao extends Model
{
    /** @use HasFactory<PessoaDelegacaoFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tipo_participacao' => TipoParticipacaoDelegacao::class,
            'status_inscricao' => StatusInscricao::class,
            'cracha_liberado' => 'boolean',
            'nivel_curso' => NivelCurso::class,
            'modalidade_ensino' => ModalidadeEnsino::class,
            'matricula_ativa' => 'boolean',
            'percentual_frequencia' => 'decimal:2',
            'inscrito_em' => 'immutable_datetime',
        ];
    }

    /**
     * @return BelongsTo<Delegacao, $this>
     */
    public function delegacao(): BelongsTo
    {
        return $this->belongsTo(Delegacao::class, 'delegacao_id');
    }

    /**
     * @return BelongsTo<Pessoa, $this>
     */
    public function pessoa(): BelongsTo
    {
        return $this->belongsTo(Pessoa::class, 'pessoa_id');
    }

    /**
     * @return HasMany<Documento, $this>
     */
    public function documentos(): HasMany
    {
        return $this->hasMany(Documento::class, 'pessoa_delegacao_id');
    }

    /**
     * @return HasMany<PessoaCompetidor, $this>
     */
    public function participacoesCompetidores(): HasMany
    {
        return $this->hasMany(PessoaCompetidor::class, 'pessoa_delegacao_id');
    }

    /**
     * @return HasMany<Ocorrencia, $this>
     */
    public function ocorrencias(): HasMany
    {
        return $this->hasMany(Ocorrencia::class, 'pessoa_delegacao_id');
    }
}
