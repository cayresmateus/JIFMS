<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grupos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('fase_id');
            $table->unsignedBigInteger('evento_categoria_id');
            $table->string('nome', 50);
            $table->timestampsTz();

            $table->unique(['fase_id', 'nome']);
            $table->unique(['id', 'fase_id']);
            $table->unique(['id', 'evento_categoria_id']);

            $table->foreign(['fase_id', 'evento_categoria_id'], 'fk_grupo_fase')
                ->references(['id', 'evento_categoria_id'])
                ->on('fases_competicao')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grupos');
    }
};
