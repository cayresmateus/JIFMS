<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grupos_competidores', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('grupo_id');
            $table->unsignedBigInteger('evento_categoria_id');
            $table->unsignedBigInteger('competidor_id');
            $table->decimal('pontos', 8, 2)->default(0);
            $table->decimal('indice_tecnico', 10, 4)->nullable();
            $table->smallInteger('classificacao')->nullable();
            $table->timestampsTz();

            $table->unique(['grupo_id', 'competidor_id']);

            $table->foreign(['grupo_id', 'evento_categoria_id'], 'fk_gc_grupo')
                ->references(['id', 'evento_categoria_id'])
                ->on('grupos')
                ->cascadeOnDelete();

            $table->foreign(['competidor_id', 'evento_categoria_id'], 'fk_gc_competidor')
                ->references(['id', 'evento_categoria_id'])
                ->on('competidores')
                ->cascadeOnDelete();
        });

        DB::statement('ALTER TABLE grupos_competidores ADD CONSTRAINT chk_gc_classificacao CHECK (classificacao IS NULL OR classificacao > 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('grupos_competidores');
    }
};
