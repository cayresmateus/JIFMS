@props([
    'gruposMenu',
    'usuario',
    'resumoContexto',
    'navLabel' => 'Navegação principal',
])

<nav aria-label="{{ $navLabel }}" class="space-y-5">
    @foreach ($gruposMenu as $nomeGrupo => $itens)
        <div>
            <p class="px-3 text-[0.7rem] font-semibold tracking-wider text-ink-muted uppercase">{{ $nomeGrupo }}</p>
            <ul class="mt-1.5 space-y-1">
                @foreach ($itens as $item)
                    <li>
                        <a
                            href="{{ route($item['route']) }}"
                            @if ($item['ativo']) aria-current="page" @endif
                            @class([
                                'flex items-center gap-2.5 rounded-lg px-3 py-2 text-[0.84375rem] leading-snug transition-colors',
                                'bg-ifms-50 font-semibold text-ifms-700' => $item['ativo'],
                                'font-medium text-ink-secondary hover:bg-canvas hover:text-ink' => ! $item['ativo'],
                            ])
                        >
                            <x-ui.icon :name="$item['icon']" @class(['text-ifms-600' => $item['ativo'], 'text-ink-muted' => ! $item['ativo']]) />
                            <span class="truncate">{{ $item['label'] }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    @endforeach
</nav>
