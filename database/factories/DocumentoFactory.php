<?php

namespace Database\Factories;

use App\Enums\StatusDocumento;
use App\Enums\TipoDocumento;
use App\Models\Delegacao;
use App\Models\Documento;
use App\Models\Pessoa;
use App\Models\PessoaDelegacao;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Documento>
 */
class DocumentoFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tipo' => TipoDocumento::RgOuEquivalente,
            'arquivo_url' => 'documentos/'.fake()->uuid().'.pdf',
            'data_emissao' => '2026-04-20',
            'status_validacao' => StatusDocumento::Enviado,
            'observacao_validacao' => null,
            'enviado_em' => now(),
            'pessoa_id' => Pessoa::factory(),
            'pessoa_delegacao_id' => null,
            'delegacao_id' => null,
        ];
    }

    public function paraPessoa(?Pessoa $pessoa = null): static
    {
        return $this->state(fn (array $attributes): array => [
            'tipo' => TipoDocumento::Foto3x4,
            'pessoa_id' => $pessoa?->id ?? Pessoa::factory(),
            'pessoa_delegacao_id' => null,
            'delegacao_id' => null,
        ]);
    }

    public function paraPessoaDelegacao(?PessoaDelegacao $pessoaDelegacao = null): static
    {
        return $this->state(fn (array $attributes): array => [
            'tipo' => TipoDocumento::BoletimFrequencia,
            'pessoa_id' => null,
            'pessoa_delegacao_id' => $pessoaDelegacao?->id ?? PessoaDelegacao::factory(),
            'delegacao_id' => null,
        ]);
    }

    public function paraDelegacao(?Delegacao $delegacao = null): static
    {
        return $this->state(fn (array $attributes): array => [
            'tipo' => TipoDocumento::TermoUnicoResponsaveis,
            'pessoa_id' => null,
            'pessoa_delegacao_id' => null,
            'delegacao_id' => $delegacao?->id ?? Delegacao::factory(),
        ]);
    }
}
