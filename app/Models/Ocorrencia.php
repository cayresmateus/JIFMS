<?php

namespace App\Models;

use App\Enums\TipoOcorrencia;
use App\Policies\OcorrenciaPolicy;
use Database\Factories\OcorrenciaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[UsePolicy(OcorrenciaPolicy::class)]
#[Table('ocorrencias')]
#[Fillable([
    'evento_id',
    'confronto_id',
    'competidor_id',
    'pessoa_delegacao_id',
    'autor_registro_id',
    'tipo',
    'descricao',
    'registrada_em',
    'jogos_suspensao',
    'decisao_comissao',
    'julgada_em',
])]
class Ocorrencia extends Model
{
    /** @use HasFactory<OcorrenciaFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tipo' => TipoOcorrencia::class,
            'registrada_em' => 'immutable_datetime',
            'jogos_suspensao' => 'integer',
            'julgada_em' => 'immutable_datetime',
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
     * @return BelongsTo<Confronto, $this>
     */
    public function confronto(): BelongsTo
    {
        return $this->belongsTo(Confronto::class, 'confronto_id');
    }

    /**
     * @return BelongsTo<Competidor, $this>
     */
    public function competidor(): BelongsTo
    {
        return $this->belongsTo(Competidor::class, 'competidor_id');
    }

    /**
     * @return BelongsTo<PessoaDelegacao, $this>
     */
    public function pessoaDelegacao(): BelongsTo
    {
        return $this->belongsTo(PessoaDelegacao::class, 'pessoa_delegacao_id');
    }

    /**
     * @return BelongsTo<Pessoa, $this>
     */
    public function autorRegistro(): BelongsTo
    {
        return $this->belongsTo(Pessoa::class, 'autor_registro_id');
    }
}
