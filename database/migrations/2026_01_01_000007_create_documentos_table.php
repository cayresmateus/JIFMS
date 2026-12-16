<?php

use App\Enums\StatusDocumento;
use App\Enums\TipoDocumento;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documentos', function (Blueprint $table) {
            $table->id();
            $table->string('tipo', 50);
            $table->text('arquivo_url');
            $table->date('data_emissao')->nullable();
            $table->string('status_validacao', 20)->default(StatusDocumento::Enviado->value);
            $table->text('observacao_validacao')->nullable();
            $table->timestampTz('enviado_em')->useCurrent();
            $table->foreignId('pessoa_id')->nullable()->constrained('pessoas')->cascadeOnDelete();
            $table->foreignId('pessoa_delegacao_id')->nullable()->constrained('pessoas_delegacoes')->cascadeOnDelete();
            $table->foreignId('delegacao_id')->nullable()->constrained('delegacoes')->cascadeOnDelete();
            $table->timestampsTz();

            $table->index(['pessoa_delegacao_id', 'tipo'], 'idx_documentos_pessoa_deleg');
            $table->index(['delegacao_id', 'tipo'], 'idx_documentos_delegacao');
        });

        $tipos = implode(', ', array_map(fn (string $v): string => "'{$v}'", TipoDocumento::values()));
        $status = implode(', ', array_map(fn (string $v): string => "'{$v}'", StatusDocumento::values()));

        DB::statement("ALTER TABLE documentos ADD CONSTRAINT chk_documentos_tipo CHECK (tipo IN ({$tipos}))");
        DB::statement("ALTER TABLE documentos ADD CONSTRAINT chk_documentos_status CHECK (status_validacao IN ({$status}))");
        DB::statement('ALTER TABLE documentos ADD CONSTRAINT chk_documento_tem_contexto CHECK (pessoa_id IS NOT NULL OR pessoa_delegacao_id IS NOT NULL OR delegacao_id IS NOT NULL)');
    }

    public function down(): void
    {
        Schema::dropIfExists('documentos');
    }
};
