<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pessoas', function (Blueprint $table) {
            $table->id();
            $table->string('nome_completo', 200);
            $table->char('cpf', 11)->unique();
            $table->string('rg', 30)->nullable();
            $table->date('data_nascimento');
            $table->string('email', 180)->nullable();
            $table->string('telefone', 30)->nullable();
            $table->timestampsTz();
        });

        DB::statement("ALTER TABLE pessoas ADD CONSTRAINT chk_pessoas_cpf_digitos CHECK (cpf ~ '^[0-9]{11}$')");
    }

    public function down(): void
    {
        Schema::dropIfExists('pessoas');
    }
};
