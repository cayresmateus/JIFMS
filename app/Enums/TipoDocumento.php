<?php

namespace App\Enums;

enum TipoDocumento: string
{
    case RgOuEquivalente = 'RG_OU_EQUIVALENTE';
    case Foto3x4 = 'FOTO_3X4';
    case BoletimFrequencia = 'BOLETIM_FREQUENCIA';
    case ComprovanteMatricula = 'COMPROVANTE_MATRICULA';
    case DeclaracaoRegularidadeAnexoI = 'DECLARACAO_REGULARIDADE_ANEXO_I';
    case AutorizacaoDirgeServidor = 'AUTORIZACAO_DIRGE_SERVIDOR';
    case ComprovanteVinculoProjeto = 'COMPROVANTE_VINCULO_PROJETO';
    case TermoUnicoResponsaveis = 'TERMO_UNICO_RESPONSAVEIS';
    case DeclaracaoSubstituicaoExclusao = 'DECLARACAO_SUBSTITUICAO_EXCLUSAO';
    case DeclaracaoRealocacao = 'DECLARACAO_REALOCACAO';

    public function label(): string
    {
        return match ($this) {
            self::RgOuEquivalente => 'RG ou Documento Equivalente',
            self::Foto3x4 => 'Foto 3x4 Recente',
            self::BoletimFrequencia => 'Boletim / Relatório de Frequência',
            self::ComprovanteMatricula => 'Comprovante de Matrícula Ativa',
            self::DeclaracaoRegularidadeAnexoI => 'Declaração Complementar (Anexo I)',
            self::AutorizacaoDirgeServidor => 'Autorização da DIRGE (Servidor)',
            self::ComprovanteVinculoProjeto => 'Comprovante de Vínculo com Projeto',
            self::TermoUnicoResponsaveis => 'Termo Único de Responsáveis',
            self::DeclaracaoSubstituicaoExclusao => 'Declaração de Substituição / Exclusão',
            self::DeclaracaoRealocacao => 'Declaração de Realocação',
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
