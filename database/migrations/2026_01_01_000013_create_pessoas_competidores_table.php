<?php

use App\Enums\FuncaoCompetidor;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pessoas_competidores', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('competidor_id');
            $table->unsignedBigInteger('delegacao_id');
            $table->unsignedBigInteger('pessoa_delegacao_id');
            $table->string('funcao', 20)->default(FuncaoCompetidor::Titular->value);
            $table->smallInteger('numero_camisa')->nullable();
            $table->timestampsTz();

            $table->unique(['competidor_id', 'pessoa_delegacao_id']);

            $table->foreign(['competidor_id', 'delegacao_id'], 'fk_pc_competidor')
                ->references(['id', 'delegacao_id'])
                ->on('competidores')
                ->cascadeOnDelete();

            $table->foreign(['pessoa_delegacao_id', 'delegacao_id'], 'fk_pc_pessoa_delegacao')
                ->references(['id', 'delegacao_id'])
                ->on('pessoas_delegacoes')
                ->cascadeOnDelete();
        });

        $funcoes = implode(', ', array_map(fn (string $v): string => "'{$v}'", FuncaoCompetidor::values()));

        DB::statement("ALTER TABLE pessoas_competidores ADD CONSTRAINT chk_pc_funcao CHECK (funcao IN ({$funcoes}))");
        DB::statement('ALTER TABLE pessoas_competidores ADD CONSTRAINT chk_pc_numero_camisa CHECK (numero_camisa IS NULL OR numero_camisa > 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('pessoas_competidores');
    }
};
