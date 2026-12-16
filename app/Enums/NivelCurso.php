<?php

namespace App\Enums;

enum NivelCurso: string
{
    case TecnicoIntegrado = 'TECNICO_INTEGRADO';
    case TecnicoIntegradoEja = 'TECNICO_INTEGRADO_EJA';
    case TecnicoConcomitante = 'TECNICO_CONCOMITANTE';
    case TecnicoSubsequente = 'TECNICO_SUBSEQUENTE';
    case Superior = 'SUPERIOR';
    case PosGraduacao = 'POS_GRADUACAO';

    public function label(): string
    {
        return match ($this) {
            self::TecnicoIntegrado => 'Técnico Integrado',
            self::TecnicoIntegradoEja => 'Técnico Integrado (EJA)',
            self::TecnicoConcomitante => 'Técnico Concomitante',
            self::TecnicoSubsequente => 'Técnico Subsequente',
            self::Superior => 'Superior',
            self::PosGraduacao => 'Pós-Graduação',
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
