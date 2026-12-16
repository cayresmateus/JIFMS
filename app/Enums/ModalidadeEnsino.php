<?php

namespace App\Enums;

enum ModalidadeEnsino: string
{
    case Presencial = 'PRESENCIAL';
    case Ead = 'EAD';
    case Fic = 'FIC';

    public function label(): string
    {
        return match ($this) {
            self::Presencial => 'Presencial',
            self::Ead => 'Educação a Distância (EAD)',
            self::Fic => 'Formação Inicial e Continuada (FIC)',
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
