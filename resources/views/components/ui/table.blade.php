@props([
    'caption' => null,
    'responsive' => true,
])

<div
    class="jifms-table-wrapper"
    tabindex="0"
    role="region"
    @if ($caption) aria-label="{{ $caption }}" @endif
>
    <table {{ $attributes->merge(['class' => 'jifms-table '.($responsive ? 'jifms-responsive-table' : '')]) }}>
        @if ($caption)
            <caption class="sr-only">{{ $caption }}</caption>
        @endif

        @isset($head)
            <thead>
                {{ $head }}
            </thead>
        @endisset

        <tbody>
            {{ $slot }}
        </tbody>
    </table>
</div>
