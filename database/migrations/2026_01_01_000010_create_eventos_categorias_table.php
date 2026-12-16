<?php

use App\Enums\GeneroNaipe;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('eventos_categorias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evento_id')->constrained('eventos')->cascadeOnDelete();
            $table->foreignId('categoria_id')->constrained('categorias')->restrictOnDelete();
            $table->string('genero', 20);
            $table->smallInteger('max_inscritos_delegacao');
            $table->smallInteger('min_atletas_jogo')->default(1);
            $table->smallInteger('num_suplentes')->default(0);
            $table->smallInteger('min_delegacoes')->default(3);
            $table->smallInteger('placar_wo_vencedor')->default(1);
            $table->smallInteger('placar_wo_perdedor')->default(0);
            $table->timestampsTz();

            $table->unique(['evento_id', 'categoria_id', 'genero']);
            $table->unique(['id', 'evento_id']);
            $table->index('evento_id', 'idx_eventos_cat_evento');
        });

        $generos = implode(', ', array_map(fn (string $v): string => "'{$v}'", GeneroNaipe::values()));

        DB::statement("ALTER TABLE eventos_categorias ADD CONSTRAINT chk_ec_genero CHECK (genero IN ({$generos}))");
        DB::statement('ALTER TABLE eventos_categorias ADD CONSTRAINT chk_ec_limites CHECK (max_inscritos_delegacao > 0 AND min_atletas_jogo > 0 AND num_suplentes >= 0 AND min_delegacoes >= 1)');
    }

    public function down(): void
    {
        Schema::dropIfExists('eventos_categorias');
    }
};
