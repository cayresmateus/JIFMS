<?php

namespace Database\Factories;

use App\Enums\ModalidadeEnsino;
use App\Enums\NivelCurso;
use App\Enums\StatusInscricao;
use App\Enums\TipoParticipacaoDelegacao;
use App\Models\Delegacao;
use App\Models\Pessoa;
use App\Models\PessoaDelegacao;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PessoaDelegacao>
 */
class PessoaDelegacaoFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'delegacao_id' => Delegacao::factory(),
            'pessoa_id' => Pessoa::factory(),
            'tipo_participacao' => TipoParticipacaoDelegacao::EstudanteAtleta,
            'status_inscricao' => StatusInscricao::Pendente,
            'cracha_liberado' => false,
            'matricula' => fake()->numerify('2026######'),
            'curso' => 'Técnico em Informática',
            'nivel_curso' => NivelCurso::TecnicoIntegrado,
            'modalidade_ensino' => ModalidadeEnsino::Presencial,
            'periodo_semestre' => '3º Semestre',
            'matricula_ativa' => true,
            'percentual_frequencia' => 88.50,
            'siape' => null,
            'projeto_vinculo' => null,
            'inscrito_em' => now(),
        ];
    }

    public function estudanteAtleta(): static
    {
        return $this->state(fn (array $attributes): array => [
            'tipo_participacao' => TipoParticipacaoDelegacao::EstudanteAtleta,
            'matricula' => fake()->numerify('2026######'),
            'curso' => 'Técnico em Informática',
            'nivel_curso' => NivelCurso::TecnicoIntegrado,
            'modalidade_ensino' => ModalidadeEnsino::Presencial,
            'matricula_ativa' => true,
            'percentual_frequencia' => 85.00,
            'siape' => null,
            'projeto_vinculo' => null,
        ]);
    }

    public function chefeDelegacao(): static
    {
        return $this->state(fn (array $attributes): array => [
            'tipo_participacao' => TipoParticipacaoDelegacao::ChefeDelegacao,
            'matricula' => null,
            'curso' => null,
            'nivel_curso' => null,
            'modalidade_ensino' => null,
            'periodo_semestre' => null,
            'matricula_ativa' => null,
            'percentual_frequencia' => null,
            'siape' => fake()->numerify('#######'),
        ]);
    }

    public function servidorEdFisica(): static
    {
        return $this->state(fn (array $attributes): array => [
            'tipo_participacao' => TipoParticipacaoDelegacao::ServidorEdFisica,
            'matricula' => null,
            'curso' => null,
            'nivel_curso' => null,
            'modalidade_ensino' => null,
            'periodo_semestre' => null,
            'matricula_ativa' => null,
            'percentual_frequencia' => null,
            'siape' => fake()->numerify('#######'),
        ]);
    }

    public function servidorOutro(): static
    {
        return $this->state(fn (array $attributes): array => [
            'tipo_participacao' => TipoParticipacaoDelegacao::ServidorOutro,
            'matricula' => null,
            'curso' => null,
            'nivel_curso' => null,
            'modalidade_ensino' => null,
            'periodo_semestre' => null,
            'matricula_ativa' => null,
            'percentual_frequencia' => null,
            'siape' => fake()->numerify('#######'),
        ]);
    }

    public function docenteExterno(): static
    {
        return $this->state(fn (array $attributes): array => [
            'tipo_participacao' => TipoParticipacaoDelegacao::DocenteExterno,
            'matricula' => null,
            'curso' => null,
            'nivel_curso' => null,
            'modalidade_ensino' => null,
            'periodo_semestre' => null,
            'matricula_ativa' => null,
            'percentual_frequencia' => null,
            'siape' => null,
            'projeto_vinculo' => 'Projeto de Extensão Esportiva IFMS',
        ]);
    }
}
