<?php

namespace App\Enums;

enum PerfilUsuario: string
{
    case Administrador = 'ADMINISTRADOR';
    case Secretaria = 'SECRETARIA';
    case ChefeComissao = 'CHEFE_COMISSAO';
    case AuxiliarComissao = 'AUXILIAR_COMISSAO';
    case Mesario = 'MESARIO';
    case ChefeDelegacao = 'CHEFE_DELEGACAO';

    public function label(): string
    {
        return match ($this) {
            self::Administrador => 'Administrador',
            self::Secretaria => 'Secretaria',
            self::ChefeComissao => 'Chefe de Comissão',
            self::AuxiliarComissao => 'Auxiliar de Comissão',
            self::Mesario => 'Mesário',
            self::ChefeDelegacao => 'Chefe de Delegação',
        };
    }

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
