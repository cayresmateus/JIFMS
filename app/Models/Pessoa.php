<?php

namespace App\Models;

use App\Policies\PessoaPolicy;
use Database\Factories\PessoaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[UsePolicy(PessoaPolicy::class)]
#[Table('pessoas')]
#[Fillable(['nome_completo', 'cpf', 'rg', 'data_nascimento', 'email', 'telefone'])]
class Pessoa extends Model
{
    /** @use HasFactory<PessoaFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'data_nascimento' => 'immutable_date',
        ];
    }

    /**
     * @return HasOne<User, $this>
     */
    public function usuario(): HasOne
    {
        return $this->hasOne(User::class, 'pessoa_id');
    }

    /**
     * @return HasMany<ComissaoOrganizadora, $this>
     */
    public function participacoesComissao(): HasMany
    {
        return $this->hasMany(ComissaoOrganizadora::class, 'pessoa_id');
    }

    /**
     * @return HasMany<PessoaDelegacao, $this>
     */
    public function participacoesDelegacoes(): HasMany
    {
        return $this->hasMany(PessoaDelegacao::class, 'pessoa_id');
    }

    /**
     * @return HasMany<Documento, $this>
     */
    public function documentos(): HasMany
    {
        return $this->hasMany(Documento::class, 'pessoa_id');
    }
}
