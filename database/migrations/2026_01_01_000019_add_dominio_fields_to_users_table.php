<?php

use App\Enums\PerfilUsuario;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('pessoa_id')->nullable()->unique()->after('id')->constrained('pessoas')->nullOnDelete();
            $table->string('perfil', 40)->default(PerfilUsuario::Mesario->value)->after('password');
            $table->boolean('ativo')->default(true)->after('perfil');
        });

        $perfis = implode(', ', array_map(fn (string $v): string => "'{$v}'", PerfilUsuario::values()));

        DB::statement("ALTER TABLE users ADD CONSTRAINT chk_users_perfil CHECK (perfil IN ({$perfis}))");
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE users DROP CONSTRAINT IF EXISTS chk_users_perfil');

        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('pessoa_id');
            $table->dropColumn(['perfil', 'ativo']);
        });
    }
};
