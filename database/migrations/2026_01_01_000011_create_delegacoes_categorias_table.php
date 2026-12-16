<?php

use App\Enums\StatusInscricao;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('delegacoes_categorias', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('evento_id');
            $table->unsignedBigInteger('delegacao_id');
            $table->unsignedBigInteger('evento_categoria_id');
            $table->string('status', 20)->default(StatusInscricao::Pendente->value);
            $table->timestampTz('inscrita_em')->useCurrent();
            $table->timestampsTz();

            $table->unique(['delegacao_id', 'evento_categoria_id']);
            $table->unique(['id', 'delegacao_id', 'evento_categoria_id']);

            $table->foreign(['delegacao_id', 'evento_id'], 'fk_dc_delegacao')
                ->references(['id', 'evento_id'])
                ->on('delegacoes')
                ->cascadeOnDelete();

            $table->foreign(['evento_categoria_id', 'evento_id'], 'fk_dc_evento_categoria')
                ->references(['id', 'evento_id'])
                ->on('eventos_categorias')
                ->cascadeOnDelete();
        });

        $status = implode(', ', array_map(fn (string $v): string => "'{$v}'", StatusInscricao::values()));

        DB::statement("ALTER TABLE delegacoes_categorias ADD CONSTRAINT chk_dc_status CHECK (status IN ({$status}))");
    }

    public function down(): void
    {
        Schema::dropIfExists('delegacoes_categorias');
    }
};
