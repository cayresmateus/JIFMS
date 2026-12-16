<?php

namespace App\Enums;

enum StatusDocumento: string
{
    case Enviado = 'ENVIADO';
    case Aprovado = 'APROVADO';
    case Rejeitado = 'REJEITADO';

    public function label(): string
    {
        return match ($this) {
            self::Enviado => 'Enviado',
            self::Aprovado => 'Aprovado',
            self::Rejeitado => 'Rejeitado',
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
