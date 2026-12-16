<?php

namespace App\Enums;

enum GeneroNaipe: string
{
    case Masculino = 'MASCULINO';
    case Feminino = 'FEMININO';
    case Misto = 'MISTO';

    public function label(): string
    {
        return match ($this) {
            self::Masculino => 'Masculino',
            self::Feminino => 'Feminino',
            self::Misto => 'Misto',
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
