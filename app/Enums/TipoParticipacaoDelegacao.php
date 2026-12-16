<?php

namespace App\Enums;

enum TipoParticipacaoDelegacao: string
{
    case EstudanteAtleta = 'ESTUDANTE_ATLETA';
    case ChefeDelegacao = 'CHEFE_DELEGACAO';
    case ServidorEdFisica = 'SERVIDOR_ED_FISICA';
    case ServidorOutro = 'SERVIDOR_OUTRO';
    case DocenteExterno = 'DOCENTE_EXTERNO';

    public function label(): string
    {
        return match ($this) {
            self::EstudanteAtleta => 'Estudante-Atleta',
            self::ChefeDelegacao => 'Chefe de Delegação',
            self::ServidorEdFisica => 'Servidor de Educação Física',
            self::ServidorOutro => 'Outro Servidor',
            self::DocenteExterno => 'Docente Externo',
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
