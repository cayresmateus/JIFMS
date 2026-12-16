<?php

use App\Enums\TipoFase;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fases_competicao', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evento_categoria_id')->constrained('eventos_categorias')->cascadeOnDelete();
            $table->string('nome', 100);
            $table->string('tipo', 30);
            $table->smallInteger('ordem');
            $table->timestampsTz();

            $table->unique(['evento_categoria_id', 'ordem']);
            $table->unique(['id', 'evento_categoria_id']);
        });

        $tipos = implode(', ', array_map(fn (string $v): string => "'{$v}'", TipoFase::values()));

        DB::statement("ALTER TABLE fases_competicao ADD CONSTRAINT chk_fases_tipo CHECK (tipo IN ({$tipos}))");
        DB::statement('ALTER TABLE fases_competicao ADD CONSTRAINT chk_fases_ordem CHECK (ordem > 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('fases_competicao');
    }
};
