<?php

use App\Enums\StatusConfronto;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('confrontos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('fase_id');
            $table->unsignedBigInteger('evento_categoria_id');
            $table->unsignedBigInteger('grupo_id')->nullable();
            $table->smallInteger('numero_rodada')->nullable();
            $table->timestampTz('data_hora_prevista')->nullable();
            $table->timestampTz('data_hora_inicio')->nullable();
            $table->timestampTz('data_hora_fim')->nullable();
            $table->string('local_disputa', 150)->nullable();
            $table->string('status', 20)->default(StatusConfronto::Agendado->value);
            $table->text('observacoes_sumula')->nullable();
            $table->timestampsTz();

            $table->unique(['id', 'evento_categoria_id']);
            $table->index(['fase_id', 'grupo_id'], 'idx_confrontos_fase_grupo');

            $table->foreign(['fase_id', 'evento_categoria_id'], 'fk_conf_fase')
                ->references(['id', 'evento_categoria_id'])
                ->on('fases_competicao')
                ->cascadeOnDelete();
        });

        $status = implode(', ', array_map(fn (string $v): string => "'{$v}'", StatusConfronto::values()));

        DB::statement('ALTER TABLE confrontos ADD CONSTRAINT fk_conf_grupo_mesma_fase FOREIGN KEY (grupo_id, fase_id) REFERENCES grupos(id, fase_id) ON DELETE SET NULL (grupo_id)');
        DB::statement("ALTER TABLE confrontos ADD CONSTRAINT chk_conf_status CHECK (status IN ({$status}))");
        DB::statement('ALTER TABLE confrontos ADD CONSTRAINT chk_conf_rodada CHECK (numero_rodada IS NULL OR numero_rodada > 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('confrontos');
    }
};
