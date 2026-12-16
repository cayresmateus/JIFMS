<?php

namespace App\Models;

use App\Policies\ModalidadePolicy;
use Database\Factories\ModalidadeFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[UsePolicy(ModalidadePolicy::class)]
#[Table('modalidades')]
#[Fillable(['nome', 'is_individual'])]
class Modalidade extends Model
{
    /** @use HasFactory<ModalidadeFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_individual' => 'boolean',
        ];
    }

    /**
     * @return HasMany<Categoria, $this>
     */
    public function categorias(): HasMany
    {
        return $this->hasMany(Categoria::class, 'modalidade_id');
    }
}
