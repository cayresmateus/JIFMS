<?php

use App\Enums\ModalidadeEnsino;
use App\Enums\NivelCurso;
use App\Enums\StatusInscricao;
use App\Enums\TipoParticipacaoDelegacao;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pessoas_delegacoes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('delegacao_id')->constrained('delegacoes')->cascadeOnDelete();
            $table->foreignId('pessoa_id')->constrained('pessoas')->restrictOnDelete();
            $table->string('tipo_participacao', 30);
            $table->string('status_inscricao', 20)->default(StatusInscricao::Pendente->value);
            $table->boolean('cracha_liberado')->default(false);
            $table->string('matricula', 40)->nullable();
            $table->string('curso', 150)->nullable();
            $table->string('nivel_curso', 40)->nullable();
            $table->string('modalidade_ensino', 20)->nullable();
            $table->string('periodo_semestre', 40)->nullable();
            $table->boolean('matricula_ativa')->nullable();
            $table->decimal('percentual_frequencia', 5, 2)->nullable();
            $table->string('siape', 20)->nullable();
            $table->string('projeto_vinculo', 200)->nullable();
            $table->timestampTz('inscrito_em')->useCurrent();
            $table->timestampsTz();

            $table->unique(['delegacao_id', 'pessoa_id']);
            $table->unique(['id', 'delegacao_id']);
            $table->index(['delegacao_id', 'tipo_participacao'], 'idx_pessoas_deleg_delegacao');
        });

        $tipos = implode(', ', array_map(fn (string $v): string => "'{$v}'", TipoParticipacaoDelegacao::values()));
        $status = implode(', ', array_map(fn (string $v): string => "'{$v}'", StatusInscricao::values()));
        $niveis = implode(', ', array_map(fn (string $v): string => "'{$v}'", NivelCurso::values()));
        $ensinos = implode(', ', array_map(fn (string $v): string => "'{$v}'", ModalidadeEnsino::values()));

        DB::statement("ALTER TABLE pessoas_delegacoes ADD CONSTRAINT chk_pd_tipo_participacao CHECK (tipo_participacao IN ({$tipos}))");
        DB::statement("ALTER TABLE pessoas_delegacoes ADD CONSTRAINT chk_pd_status_inscricao CHECK (status_inscricao IN ({$status}))");
        DB::statement("ALTER TABLE pessoas_delegacoes ADD CONSTRAINT chk_pd_nivel_curso CHECK (nivel_curso IS NULL OR nivel_curso IN ({$niveis}))");
        DB::statement("ALTER TABLE pessoas_delegacoes ADD CONSTRAINT chk_pd_modalidade_ensino CHECK (modalidade_ensino IS NULL OR modalidade_ensino IN ({$ensinos}))");
        DB::statement('ALTER TABLE pessoas_delegacoes ADD CONSTRAINT chk_pd_frequencia_faixa CHECK (percentual_frequencia IS NULL OR (percentual_frequencia >= 0 AND percentual_frequencia <= 100))');
        DB::statement("ALTER TABLE pessoas_delegacoes ADD CONSTRAINT chk_elegibilidade_estudante CHECK (tipo_participacao <> 'ESTUDANTE_ATLETA' OR (matricula IS NOT NULL AND curso IS NOT NULL AND nivel_curso IS NOT NULL AND modalidade_ensino = 'PRESENCIAL' AND matricula_ativa IS TRUE AND percentual_frequencia >= 75.00))");
    }

    public function down(): void
    {
        Schema::dropIfExists('pessoas_delegacoes');
    }
};
