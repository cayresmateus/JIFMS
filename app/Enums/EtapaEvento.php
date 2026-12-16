<?php

namespace App\Enums;

enum EtapaEvento: string
{
    case Intracampus = 'INTRACAMPUS';
    case Estadual = 'ESTADUAL';
    case Regional = 'REGIONAL';
    case Nacional = 'NACIONAL';

    public function label(): string
    {
        return match ($this) {
            self::Intracampus => 'Intracampus',
            self::Estadual => 'Estadual (JIFMS)',
            self::Regional => 'Regional (JIF-CO)',
            self::Nacional => 'Nacional (JIF)',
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
