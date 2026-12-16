<?php

namespace App\Enums;

enum PapelComissao: string
{
    case Presidente = 'PRESIDENTE';
    case Membro = 'MEMBRO';
    case AssessorTerceirizado = 'ASSESSOR_TERCEIRIZADO';

    public function label(): string
    {
        return match ($this) {
            self::Presidente => 'Presidente',
            self::Membro => 'Membro',
            self::AssessorTerceirizado => 'Assessor Terceirizado',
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
