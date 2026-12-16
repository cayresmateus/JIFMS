<?php

namespace App\Models;

use App\Enums\StatusDocumento;
use App\Enums\TipoDocumento;
use App\Policies\DocumentoPolicy;
use Database\Factories\DocumentoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[UsePolicy(DocumentoPolicy::class)]
#[Table('documentos')]
#[Fillable([
    'tipo',
    'arquivo_url',
    'data_emissao',
    'status_validacao',
    'observacao_validacao',
    'enviado_em',
    'pessoa_id',
    'pessoa_delegacao_id',
    'delegacao_id',
])]
class Documento extends Model
{
    /** @use HasFactory<DocumentoFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tipo' => TipoDocumento::class,
            'data_emissao' => 'immutable_date',
            'status_validacao' => StatusDocumento::class,
            'enviado_em' => 'immutable_datetime',
        ];
    }

    /**
     * @return BelongsTo<Pessoa, $this>
     */
    public function pessoa(): BelongsTo
    {
        return $this->belongsTo(Pessoa::class, 'pessoa_id');
    }

    /**
     * @return BelongsTo<PessoaDelegacao, $this>
     */
    public function pessoaDelegacao(): BelongsTo
    {
        return $this->belongsTo(PessoaDelegacao::class, 'pessoa_delegacao_id');
    }

    /**
     * @return BelongsTo<Delegacao, $this>
     */
    public function delegacao(): BelongsTo
    {
        return $this->belongsTo(Delegacao::class, 'delegacao_id');
    }
}
