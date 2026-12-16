<?php

namespace App\Enums;

enum TipoOcorrencia: string
{
    case Expulsao = 'EXPULSAO';
    case PenalidadeDisciplinar = 'PENALIDADE_DISCIPLINAR';
    case Protesto = 'PROTESTO';
    case InscricaoIrregular = 'INSCRICAO_IRREGULAR';
    case AusenciaResponsavel = 'AUSENCIA_RESPONSAVEL';
    case WoIniciativaEquipe = 'WO_INICIATIVA_EQUIPE';

    public function label(): string
    {
        return match ($this) {
            self::Expulsao => 'Expulsão',
            self::PenalidadeDisciplinar => 'Penalidade Disciplinar',
            self::Protesto => 'Protesto',
            self::InscricaoIrregular => 'Inscrição Irregular',
            self::AusenciaResponsavel => 'Ausência de Responsável',
            self::WoIniciativaEquipe => 'W.O. por Iniciativa da Equipe',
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
