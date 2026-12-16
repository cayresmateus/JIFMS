<?php

use App\Enums\PerfilUsuario;
use App\Models\User;

it('redireciona visitantes para a tela de acesso ao abrir a area administrativa', function () {
    $this->get(route('admin.painel'))->assertRedirect(route('login'));
});

it('redireciona a raiz para a tela de acesso para visitantes e para a central de operacoes quando autenticado', function () {
    $this->get('/')->assertRedirect(route('login'));

    $admin = User::factory()->administrador()->create();

    $this->actingAs($admin)
        ->get('/')
        ->assertRedirect(route('admin.painel'));
});

it('renderiza a tela de acesso institucional em pt-BR', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee('Acessar a Central de Operações')
        ->assertSee('autocomplete="username"', false)
        ->assertSee('autocomplete="current-password"', false)
        ->assertSee('spellcheck="false"', false)
        ->assertSee('Entrar')
        ->assertSee('Coordenação Geral')
        ->assertSee('Pular para o conteúdo principal');
});

it('autentica uma conta ativa, aceita e-mail em maiusculas e conduz ao destino pretendido', function () {
    $usuario = User::factory()->administrador()->create(['email' => 'admin@teste.ifms.edu.br']);
    $destinoPretendido = url('/admin?aba=confrontos');

    $this->get($destinoPretendido)->assertRedirect(route('login'));

    $this->post(route('login.store'), [
        'email' => '  ADMIN@Teste.IFMS.EDU.BR  ',
        'password' => 'password',
        'remember' => '1',
    ])->assertRedirect($destinoPretendido);

    $this->assertAuthenticatedAs($usuario);
    expect($usuario->fresh()->remember_token)->not->toBeNull();
});

it('retorna a mesma mensagem generica para credenciais invalidas, e-mail inexistente e conta inativa', function (array $cenario) {
    User::factory()->mesario()->create(['email' => 'ativo@teste.ifms.edu.br']);
    User::factory()->mesario()->create(['email' => 'inativo@teste.ifms.edu.br', 'ativo' => false]);

    $resposta = $this->from(route('login'))->post(route('login.store'), $cenario);

    $resposta->assertRedirect(route('login'))
        ->assertSessionHasErrors(['email' => 'Credenciais inválidas ou conta sem permissão de acesso.'])
        ->assertSessionHasInput('email', $cenario['email']);

    $this->assertGuest();
})->with([
    'senha incorreta' => [['email' => 'ativo@teste.ifms.edu.br', 'password' => 'errada']],
    'email inexistente' => [['email' => 'ninguem@teste.ifms.edu.br', 'password' => 'password']],
    'conta inativa com senha correta' => [['email' => 'inativo@teste.ifms.edu.br', 'password' => 'password']],
]);

it('encerra imediatamente a sessao de uma conta desativada durante a navegacao', function () {
    $usuario = User::factory()->secretaria()->create();
    $usuario->update(['ativo' => false]);

    $this->actingAs($usuario->fresh())
        ->get(route('admin.painel'))
        ->assertRedirect(route('login'))
        ->assertSessionHasErrors('email');

    $this->assertGuest();
});

it('bloqueia novas tentativas apos 5 falhas por minuto informando o tempo restante', function () {
    User::factory()->mesario()->create(['email' => 'bloqueio@teste.ifms.edu.br']);

    foreach (range(1, 5) as $tentativa) {
        $this->post(route('login.store'), ['email' => 'bloqueio@teste.ifms.edu.br', 'password' => 'errada'])
            ->assertSessionHasErrors(['email' => 'Credenciais inválidas ou conta sem permissão de acesso.']);
    }

    $this->post(route('login.store'), ['email' => 'bloqueio@teste.ifms.edu.br', 'password' => 'password'])
        ->assertSessionHasErrors('email');

    expect(session('errors')->first('email'))->toContain('Muitas tentativas de acesso')->toContain('segundo');
    $this->assertGuest();

    // Outro e-mail não é bloqueado pela mesma chave, e após 60s o bloqueio expira
    $outro = User::factory()->mesario()->create(['email' => 'outro@teste.ifms.edu.br']);

    $this->post(route('login.store'), ['email' => $outro->email, 'password' => 'password'])
        ->assertRedirect(route('admin.painel'));

    $this->post(route('logout'));

    $this->travel(61)->seconds();

    $this->post(route('login.store'), ['email' => 'bloqueio@teste.ifms.edu.br', 'password' => 'password'])
        ->assertRedirect(route('admin.painel'));
});

it('encerra a sessao e exige nova autenticacao apos sair', function () {
    $usuario = User::factory()->create(['perfil' => PerfilUsuario::Mesario]);

    $this->actingAs($usuario)
        ->post(route('logout'))
        ->assertRedirect(route('login'))
        ->assertSessionHas('toast.mensagem', 'Sessão encerrada com segurança.');

    $this->assertGuest();
    $this->get(route('admin.painel'))->assertRedirect(route('login'));
});

it('redireciona usuarios autenticados que abrem a tela de acesso', function () {
    $this->actingAs(User::factory()->administrador()->create())
        ->get(route('login'))
        ->assertRedirect('/admin');
});

it('valida campos obrigatorios do formulario de acesso em pt-BR', function () {
    $this->post(route('login.store'), [])
        ->assertSessionHasErrors([
            'email' => 'Informe o e-mail institucional.',
            'password' => 'Informe a senha.',
        ]);
});
