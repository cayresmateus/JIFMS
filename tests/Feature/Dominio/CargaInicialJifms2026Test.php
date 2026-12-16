<?php

use App\Enums\EtapaEvento;
use App\Enums\GeneroNaipe;
use App\Enums\PerfilUsuario;
use App\Models\Campus;
use App\Models\Categoria;
use App\Models\Evento;
use App\Models\EventoCategoria;
use App\Models\Modalidade;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;

it('configura localizacao pt_BR e fuso horario America/Campo_Grande', function () {
    expect(config('app.name'))->toBe('JIFMS')
        ->and(config('app.locale'))->toBe('pt_BR')
        ->and(config('app.fallback_locale'))->toBe('pt_BR')
        ->and(config('app.faker_locale'))->toBe('pt_BR')
        ->and(config('app.timezone'))->toBe('America/Campo_Grande');
});

it('carrega dados oficiais do JIFMS Campo Grande 2026 de forma idempotente', function () {
    $this->seed(DatabaseSeeder::class);
    $this->seed(DatabaseSeeder::class);

    $evento = Evento::query()->where('nome', 'JIFMS Campo Grande 2026')->firstOrFail();

    expect(Campus::query()->count())->toBe(10)
        ->and(Evento::query()->count())->toBe(1)
        ->and(Modalidade::query()->count())->toBe(10)
        ->and(Categoria::query()->count())->toBe(11)
        ->and(EventoCategoria::query()->count())->toBe(22)
        ->and(User::query()->where('perfil', PerfilUsuario::Administrador)->count())->toBe(1)
        ->and($evento->etapa)->toBe(EtapaEvento::Estadual)
        ->and($evento->campusSede->sigla)->toBe('CG')
        ->and($evento->ano_nascimento_minimo)->toBe(2007)
        ->and($evento->data_inicio_evento->toDateString())->toBe('2026-05-26')
        ->and($evento->data_fim_evento->toDateString())->toBe('2026-05-30');

    $basqueteM = EventoCategoria::query()
        ->where('evento_id', $evento->id)
        ->where('genero', GeneroNaipe::Masculino)
        ->whereHas('categoria.modalidade', fn ($q) => $q->where('nome', 'Basquetebol'))
        ->firstOrFail();

    $voleiF = EventoCategoria::query()
        ->where('evento_id', $evento->id)
        ->where('genero', GeneroNaipe::Feminino)
        ->whereHas('categoria.modalidade', fn ($q) => $q->where('nome', 'Voleibol'))
        ->firstOrFail();

    $handebolM = EventoCategoria::query()
        ->where('evento_id', $evento->id)
        ->where('genero', GeneroNaipe::Masculino)
        ->whereHas('categoria.modalidade', fn ($q) => $q->where('nome', 'Handebol'))
        ->firstOrFail();

    expect($basqueteM->max_inscritos_delegacao)->toBe(10)
        ->and($basqueteM->placar_wo_vencedor)->toBe(20)
        ->and($basqueteM->placar_wo_perdedor)->toBe(0)
        ->and($voleiF->max_inscritos_delegacao)->toBe(11)
        ->and($voleiF->placar_wo_vencedor)->toBe(2)
        ->and($handebolM->max_inscritos_delegacao)->toBe(12)
        ->and($handebolM->placar_wo_vencedor)->toBe(1);
});
