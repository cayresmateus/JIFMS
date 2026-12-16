<?php

namespace App\Enums;

enum FuncaoCompetidor: string
{
    case Titular = 'TITULAR';
    case Suplente = 'SUPLENTE';
    case Tecnico = 'TECNICO';

    public function label(): string
    {
        return match ($this) {
            self::Titular => 'Titular',
            self::Suplente => 'Suplente',
            self::Tecnico => 'Técnico',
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
