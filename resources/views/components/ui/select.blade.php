@props([
    'name',
    'label' => null,
    'options' => [],
    'selected' => null,
    'id' => null,
    'required' => false,
    'placeholder' => null,
])

@php
    $id ??= $name;
    $erro = isset($errors) ? $errors->first($name) : null;
    $valorSelecionado = (string) old($name, $selected ?? '');
@endphp

<div class="space-y-1.5">
    @if ($label)
        <label for="{{ $id }}" class="block text-xs font-semibold text-ink-secondary">{{ $label }}</label>
    @endif

    <select
        id="{{ $id }}"
        name="{{ $name }}"
        @required($required)
        @if ($erro) aria-invalid="true" aria-describedby="{{ $id }}-erro" @endif
        {{ $attributes->merge([
            'class' => 'block w-full rounded-lg border bg-surface px-3 py-1.5 text-sm text-ink focus:border-ifms-600 '
                .($erro ? 'border-danger-ink' : 'border-border-strong'),
        ]) }}
    >
        @if ($placeholder)
            <option value="">{{ $placeholder }}</option>
        @endif

        @foreach ($options as $valor => $rotulo)
            <option value="{{ $valor }}" @selected($valorSelecionado === (string) $valor)>{{ $rotulo }}</option>
        @endforeach
    </select>

    @if ($erro)
        <p id="{{ $id }}-erro" role="alert" class="text-xs font-medium text-danger-ink">{{ $erro }}</p>
    @endif
</div>
