<?php

use App\Enums\TipoOcorrencia;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ocorrencias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evento_id')->constrained('eventos')->cascadeOnDelete();
            $table->foreignId('confronto_id')->nullable()->constrained('confrontos')->nullOnDelete();
            $table->foreignId('competidor_id')->nullable()->constrained('competidores')->nullOnDelete();
            $table->foreignId('pessoa_delegacao_id')->nullable()->constrained('pessoas_delegacoes')->nullOnDelete();
            $table->foreignId('autor_registro_id')->nullable()->constrained('pessoas')->nullOnDelete();
            $table->string('tipo', 40);
            $table->text('descricao');
            $table->timestampTz('registrada_em')->useCurrent();
            $table->smallInteger('jogos_suspensao')->default(0);
            $table->text('decisao_comissao')->nullable();
            $table->timestampTz('julgada_em')->nullable();
            $table->timestampsTz();

            $table->index(['evento_id', 'tipo'], 'idx_ocorrencias_evento_tipo');
        });

        $tipos = implode(', ', array_map(fn (string $v): string => "'{$v}'", TipoOcorrencia::values()));

        DB::statement("ALTER TABLE ocorrencias ADD CONSTRAINT chk_ocorrencias_tipo CHECK (tipo IN ({$tipos}))");
        DB::statement('ALTER TABLE ocorrencias ADD CONSTRAINT chk_ocorrencias_suspensao CHECK (jogos_suspensao >= 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('ocorrencias');
    }
};
