<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('competidores', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('delegacao_categoria_id');
            $table->unsignedBigInteger('delegacao_id');
            $table->unsignedBigInteger('evento_categoria_id');
            $table->string('nome_exibicao', 150);
            $table->smallInteger('colocacao_final')->nullable();
            $table->boolean('desclassificado')->default(false);
            $table->timestampsTz();

            $table->unique(['id', 'evento_categoria_id']);
            $table->unique(['id', 'delegacao_id']);
            $table->index('evento_categoria_id', 'idx_competidores_ev_cat');

            $table->foreign(['delegacao_categoria_id', 'delegacao_id', 'evento_categoria_id'], 'fk_comp_dc')
                ->references(['id', 'delegacao_id', 'evento_categoria_id'])
                ->on('delegacoes_categorias')
                ->cascadeOnDelete();
        });

        DB::statement('ALTER TABLE competidores ADD CONSTRAINT chk_comp_colocacao CHECK (colocacao_final IS NULL OR colocacao_final > 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('competidores');
    }
};
