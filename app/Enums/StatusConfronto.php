<?php

namespace App\Enums;

enum StatusConfronto: string
{
    case Agendado = 'AGENDADO';
    case EmAndamento = 'EM_ANDAMENTO';
    case Encerrado = 'ENCERRADO';
    case Wo = 'WO';
    case Cancelado = 'CANCELADO';

    public function label(): string
    {
        return match ($this) {
            self::Agendado => 'Agendado',
            self::EmAndamento => 'Em Andamento',
            self::Encerrado => 'Encerrado',
            self::Wo => 'W.O.',
            self::Cancelado => 'Cancelado',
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
