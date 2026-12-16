<?php

namespace App\Models;

use App\Policies\CampusPolicy;
use Database\Factories\CampusFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[UsePolicy(CampusPolicy::class)]
#[Table('campi')]
#[Fillable(['sigla', 'nome', 'cidade', 'instituicao', 'ativo'])]
class Campus extends Model
{
    /** @use HasFactory<CampusFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'ativo' => 'boolean',
        ];
    }

    /**
     * @return HasMany<Evento, $this>
     */
    public function eventosSediados(): HasMany
    {
        return $this->hasMany(Evento::class, 'campus_sede_id');
    }

    /**
     * @return HasMany<Delegacao, $this>
     */
    public function delegacoes(): HasMany
    {
        return $this->hasMany(Delegacao::class, 'campus_id');
    }
}
