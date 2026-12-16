<?php

namespace App\Enums;

enum TipoFase: string
{
    case RodizioSimples = 'RODIZIO_SIMPLES';
    case FaseGrupos = 'FASE_GRUPOS';
    case JogoExtra = 'JOGO_EXTRA';
    case QuartasFinal = 'QUARTAS_FINAL';
    case Semifinal = 'SEMIFINAL';
    case Final = 'FINAL';
    case ProvaUnica = 'PROVA_UNICA';

    public function label(): string
    {
        return match ($this) {
            self::RodizioSimples => 'Rodízio Simples',
            self::FaseGrupos => 'Fase de Grupos',
            self::JogoExtra => 'Jogo Extra',
            self::QuartasFinal => 'Quartas de Final',
            self::Semifinal => 'Semifinal',
            self::Final => 'Final',
            self::ProvaUnica => 'Prova Única',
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
