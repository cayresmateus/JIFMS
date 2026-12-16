@props([
    'name',
    'label',
    'type' => 'text',
    'value' => null,
    'id' => null,
    'required' => false,
    'hint' => null,
    'toggle' => false,
])

@php
    $id ??= $name;
    $erro = isset($errors) ? $errors->first($name) : null;
    $ehSenha = $type === 'password';
    $valor = $ehSenha ? null : old($name, $value);
    $descricao = collect([$hint ? $id.'-dica' : null, $erro ? $id.'-erro' : null])->filter()->implode(' ');
@endphp

<div class="space-y-1.5">
    <label for="{{ $id }}" class="block text-xs font-semibold text-ink-secondary">{{ $label }}</label>

    <div class="relative">
        <input
            id="{{ $id }}"
            name="{{ $name }}"
            type="{{ $type }}"
            @if ($valor !== null) value="{{ $valor }}" @endif
            @if ($type === 'email' && ! $attributes->has('spellcheck')) spellcheck="false" @endif
            @required($required)
            @if ($erro) aria-invalid="true" @endif
            @if ($descricao !== '') aria-describedby="{{ $descricao }}" @endif
            {{ $attributes->merge([
                'class' => 'block w-full rounded-lg border bg-surface px-3 py-1.5 text-sm text-ink placeholder:text-ink-muted focus:border-ifms-600 '
                    .($erro ? 'border-danger-ink ' : 'border-border-strong ')
                    .($ehSenha && $toggle ? 'pr-24' : ''),
            ]) }}
        >

        @if ($ehSenha && $toggle)
            <button
                type="button"
                data-toggle-senha
                aria-controls="{{ $id }}"
                aria-pressed="false"
                aria-label="Mostrar senha"
                class="absolute inset-y-0 right-1.5 my-1 inline-flex items-center gap-1.5 rounded-md px-2 text-xs font-semibold text-ink-secondary hover:bg-canvas"
            >
                <x-ui.icon name="olho" data-icone-mostrar />
                <x-ui.icon name="olho-fechado" data-icone-ocultar class="hidden" />
                <span data-toggle-senha-rotulo>Mostrar</span>
            </button>
        @endif
    </div>

    @if ($hint)
        <p id="{{ $id }}-dica" class="text-xs text-ink-muted">{{ $hint }}</p>
    @endif

    @if ($erro)
        <p id="{{ $id }}-erro" role="alert" class="text-xs font-medium text-danger-ink">{{ $erro }}</p>
    @endif
</div>
