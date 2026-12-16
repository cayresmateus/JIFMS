<?php

namespace App\Models;

use App\Policies\DelegacaoPolicy;
use Database\Factories\DelegacaoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[UsePolicy(DelegacaoPolicy::class)]
#[Table('delegacoes')]
#[Fillable(['evento_id', 'campus_id', 'limite_atletas', 'ratificada_em'])]
class Delegacao extends Model
{
    /** @use HasFactory<DelegacaoFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'limite_atletas' => 'integer',
            'ratificada_em' => 'immutable_datetime',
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
     * @return BelongsTo<Campus, $this>
     */
    public function campus(): BelongsTo
    {
        return $this->belongsTo(Campus::class, 'campus_id');
    }

    /**
     * @return HasMany<PessoaDelegacao, $this>
     */
    public function participantes(): HasMany
    {
        return $this->hasMany(PessoaDelegacao::class, 'delegacao_id');
    }

    /**
     * @return HasMany<Documento, $this>
     */
    public function documentos(): HasMany
    {
        return $this->hasMany(Documento::class, 'delegacao_id');
    }

    /**
     * @return HasMany<DelegacaoCategoria, $this>
     */
    public function inscricoesCategorias(): HasMany
    {
        return $this->hasMany(DelegacaoCategoria::class, 'delegacao_id');
    }

    /**
     * @return HasMany<Competidor, $this>
     */
    public function competidores(): HasMany
    {
        return $this->hasMany(Competidor::class, 'delegacao_id');
    }
}
