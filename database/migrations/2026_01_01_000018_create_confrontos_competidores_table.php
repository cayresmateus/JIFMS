<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('confrontos_competidores', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('confronto_id');
            $table->unsignedBigInteger('evento_categoria_id');
            $table->unsignedBigInteger('competidor_id');
            $table->decimal('placar', 10, 2)->nullable();
            $table->jsonb('parciais_json')->nullable();
            $table->boolean('wo')->default(false);
            $table->boolean('vencedor')->nullable();
            $table->smallInteger('ordem_posicao')->nullable();
            $table->timestampsTz();

            $table->unique(['confronto_id', 'competidor_id']);

            $table->foreign(['confronto_id', 'evento_categoria_id'], 'fk_cc_confronto')
                ->references(['id', 'evento_categoria_id'])
                ->on('confrontos')
                ->cascadeOnDelete();

            $table->foreign(['competidor_id', 'evento_categoria_id'], 'fk_cc_competidor')
                ->references(['id', 'evento_categoria_id'])
                ->on('competidores')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('confrontos_competidores');
    }
};
