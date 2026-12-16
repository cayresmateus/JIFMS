<?php

use App\Enums\EtapaEvento;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('eventos', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 200);
            $table->smallInteger('ano');
            $table->string('etapa', 30)->default(EtapaEvento::Estadual->value);
            $table->foreignId('campus_sede_id')->constrained('campi')->restrictOnDelete();
            $table->date('data_inicio_evento');
            $table->date('data_fim_evento');
            $table->timestampTz('data_inicio_inscricao');
            $table->timestampTz('data_fim_inscricao');
            $table->timestampTz('data_limite_realocacao');
            $table->smallInteger('ano_nascimento_minimo');
            $table->smallInteger('limite_cat_individual')->default(2);
            $table->smallInteger('limite_cat_coletiva')->default(2);
            $table->smallInteger('limite_atletas_delegacao')->default(30);
            $table->smallInteger('min_servidores_delegacao')->default(2);
            $table->smallInteger('prazo_max_boletim_dias')->default(30);
            $table->timestampsTz();
        });

        $etapas = implode(', ', array_map(fn (string $v): string => "'{$v}'", EtapaEvento::values()));

        DB::statement('ALTER TABLE eventos ADD CONSTRAINT chk_eventos_ano CHECK (ano >= 2000)');
        DB::statement("ALTER TABLE eventos ADD CONSTRAINT chk_eventos_etapa CHECK (etapa IN ({$etapas}))");
        DB::statement('ALTER TABLE eventos ADD CONSTRAINT chk_eventos_limites CHECK (limite_cat_individual > 0 AND limite_cat_coletiva > 0 AND limite_atletas_delegacao > 0 AND min_servidores_delegacao >= 0 AND prazo_max_boletim_dias > 0)');
        DB::statement('ALTER TABLE eventos ADD CONSTRAINT chk_eventos_datas CHECK (data_fim_evento >= data_inicio_evento AND data_fim_inscricao >= data_inicio_inscricao AND data_limite_realocacao >= data_fim_inscricao)');
    }

    public function down(): void
    {
        Schema::dropIfExists('eventos');
    }
};
