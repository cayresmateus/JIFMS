<?php

namespace App\Enums;

enum StatusInscricao: string
{
    case Pendente = 'PENDENTE';
    case Ratificada = 'RATIFICADA';
    case Irregular = 'IRREGULAR';
    case Excluida = 'EXCLUIDA';
    case Substituida = 'SUBSTITUIDA';

    public function label(): string
    {
        return match ($this) {
            self::Pendente => 'Pendente',
            self::Ratificada => 'Ratificada',
            self::Irregular => 'Irregular',
            self::Excluida => 'Excluída',
            self::Substituida => 'Substituída',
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
