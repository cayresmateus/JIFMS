<?php

namespace App\Models;

use App\Enums\PapelComissao;
use App\Enums\TipoComissao;
use App\Policies\ComissaoOrganizadoraPolicy;
use Database\Factories\ComissaoOrganizadoraFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[UsePolicy(ComissaoOrganizadoraPolicy::class)]
#[Table('comissao_organizadora')]
#[Fillable(['evento_id', 'pessoa_id', 'comissao', 'papel', 'numero_portaria'])]
class ComissaoOrganizadora extends Model
{
    /** @use HasFactory<ComissaoOrganizadoraFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'comissao' => TipoComissao::class,
            'papel' => PapelComissao::class,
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
     * @return BelongsTo<Pessoa, $this>
     */
    public function pessoa(): BelongsTo
    {
        return $this->belongsTo(Pessoa::class, 'pessoa_id');
    }
}
