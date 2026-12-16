<?php

use App\Enums\PerfilUsuario;
use App\Enums\TipoOcorrencia;
use App\Models\Confronto;
use App\Models\Evento;
use App\Models\Ocorrencia;
use App\Models\Pessoa;
use App\Models\User;
use Illuminate\Database\QueryException;

it('registra ocorrencias disciplinares e protestos com decisao da comissao', function () {
    $evento = Evento::factory()->create();
    $confronto = Confronto::factory()->create();
    $autor = Pessoa::factory()->create();

    $expulsao = Ocorrencia::factory()->create([
        'evento_id' => $evento->id,
        'confronto_id' => $confronto->id,
        'autor_registro_id' => $autor->id,
        'tipo' => TipoOcorrencia::Expulsao,
        'jogos_suspensao' => 1,
        'decisao_comissao' => 'Suspensão automática de 1 partida (Art. 22).',
        'julgada_em' => now(),
    ]);

    $protesto = Ocorrencia::factory()->create([
        'evento_id' => $evento->id,
        'confronto_id' => $confronto->id,
        'tipo' => TipoOcorrencia::Protesto,
        'jogos_suspensao' => 0,
    ]);

    expect($expulsao->tipo)->toBe(TipoOcorrencia::Expulsao)
        ->and($expulsao->jogos_suspensao)->toBe(1)
        ->and($expulsao->autorRegistro->is($autor))->toBeTrue()
        ->and($protesto->tipo)->toBe(TipoOcorrencia::Protesto)
        ->and($protesto->jogos_suspensao)->toBe(0);
});

it('rejeita jogos de suspensao negativo em ocorrencias', function () {
    expect(fn () => Ocorrencia::factory()->create(['jogos_suspensao' => -1]))
        ->toThrow(QueryException::class);
});

it('suporta contas com e sem pessoa vinculada e preserva conta quando pessoa e removida', function () {
    $admin = User::factory()->administrador()->create();
    $pessoa = Pessoa::factory()->create();
    $chefe = User::factory()->chefeDelegacao()->comPessoa($pessoa)->create();

    expect($admin->pessoa_id)->toBeNull()
        ->and($admin->perfil)->toBe(PerfilUsuario::Administrador)
        ->and($admin->ativo)->toBeTrue()
        ->and($chefe->pessoa->is($pessoa))->toBeTrue()
        ->and($pessoa->usuario->is($chefe))->toBeTrue();

    $pessoa->delete();

    expect($chefe->fresh()->pessoa_id)->toBeNull();
});

it('rejeita duas contas de acesso vinculadas a mesma pessoa', function () {
    $pessoa = Pessoa::factory()->create();
    User::factory()->secretaria()->comPessoa($pessoa)->create();

    expect(fn () => User::factory()->mesario()->comPessoa($pessoa)->create())
        ->toThrow(QueryException::class);
});
