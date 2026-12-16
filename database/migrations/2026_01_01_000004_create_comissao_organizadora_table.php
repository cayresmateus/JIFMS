<?php

use App\Enums\PapelComissao;
use App\Enums\TipoComissao;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comissao_organizadora', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evento_id')->constrained('eventos')->cascadeOnDelete();
            $table->foreignId('pessoa_id')->constrained('pessoas')->restrictOnDelete();
            $table->string('comissao', 40);
            $table->string('papel', 30)->default(PapelComissao::Membro->value);
            $table->string('numero_portaria', 60)->nullable();
            $table->timestampsTz();

            $table->unique(['evento_id', 'pessoa_id', 'comissao']);
        });

        $comissoes = implode(', ', array_map(fn (string $v): string => "'{$v}'", TipoComissao::values()));
        $papeis = implode(', ', array_map(fn (string $v): string => "'{$v}'", PapelComissao::values()));

        DB::statement("ALTER TABLE comissao_organizadora ADD CONSTRAINT chk_comissao_tipo CHECK (comissao IN ({$comissoes}))");
        DB::statement("ALTER TABLE comissao_organizadora ADD CONSTRAINT chk_comissao_papel CHECK (papel IN ({$papeis}))");
    }

    public function down(): void
    {
        Schema::dropIfExists('comissao_organizadora');
    }
};
