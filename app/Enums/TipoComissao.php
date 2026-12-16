<?php

namespace App\Enums;

enum TipoComissao: string
{
    case CoordenacaoGeral = 'COORDENACAO_GERAL';
    case Desportos = 'DESPORTOS';
    case Disciplinar = 'DISCIPLINAR';
    case RecursosMateriais = 'RECURSOS_MATERIAIS';
    case ComunicacaoMarketing = 'COMUNICACAO_MARKETING';
    case CerimonialCultura = 'CERIMONIAL_CULTURA';
    case InfraestruturaLogistica = 'INFRAESTRUTURA_LOGISTICA';
    case Saude = 'SAUDE';

    public function label(): string
    {
        return match ($this) {
            self::CoordenacaoGeral => 'Coordenação Geral',
            self::Desportos => 'Desportos',
            self::Disciplinar => 'Disciplinar',
            self::RecursosMateriais => 'Recursos Materiais',
            self::ComunicacaoMarketing => 'Comunicação e Marketing',
            self::CerimonialCultura => 'Cerimonial e Cultura',
            self::InfraestruturaLogistica => 'Infraestrutura e Logística',
            self::Saude => 'Saúde',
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
