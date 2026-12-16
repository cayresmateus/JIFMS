<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('delegacoes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evento_id')->constrained('eventos')->cascadeOnDelete();
            $table->foreignId('campus_id')->constrained('campi')->restrictOnDelete();
            $table->smallInteger('limite_atletas')->nullable();
            $table->timestampTz('ratificada_em')->nullable();
            $table->timestampsTz();

            $table->unique(['evento_id', 'campus_id']);
            $table->unique(['id', 'evento_id']);
            $table->index('evento_id', 'idx_delegacoes_evento');
        });

        DB::statement('ALTER TABLE delegacoes ADD CONSTRAINT chk_delegacoes_limite CHECK (limite_atletas IS NULL OR limite_atletas > 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('delegacoes');
    }
};
