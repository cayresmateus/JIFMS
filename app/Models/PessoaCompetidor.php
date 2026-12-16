<?php

namespace App\Models;

use App\Enums\FuncaoCompetidor;
use App\Policies\PessoaCompetidorPolicy;
use Database\Factories\PessoaCompetidorFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[UsePolicy(PessoaCompetidorPolicy::class)]
#[Table('pessoas_competidores')]
#[Fillable([
    'competidor_id',
    'delegacao_id',
    'pessoa_delegacao_id',
    'funcao',
    'numero_camisa',
])]
class PessoaCompetidor extends Model
{
    /** @use HasFactory<PessoaCompetidorFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'funcao' => FuncaoCompetidor::class,
            'numero_camisa' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Competidor, $this>
     */
    public function competidor(): BelongsTo
    {
        return $this->belongsTo(Competidor::class, 'competidor_id');
    }

    /**
     * @return BelongsTo<Delegacao, $this>
     */
    public function delegacao(): BelongsTo
    {
        return $this->belongsTo(Delegacao::class, 'delegacao_id');
    }

    /**
     * @return BelongsTo<PessoaDelegacao, $this>
     */
    public function pessoaDelegacao(): BelongsTo
    {
        return $this->belongsTo(PessoaDelegacao::class, 'pessoa_delegacao_id');
    }
}
