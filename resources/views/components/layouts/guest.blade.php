@props(['title' => null])

<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ $title ? $title.' · ' : '' }}{{ config('app.name') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-dvh bg-canvas font-sans text-ink antialiased">
        <a
            href="#conteudo-principal"
            class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:rounded-lg focus:border focus:border-border-strong focus:bg-surface focus:px-3 focus:py-2 focus:text-sm focus:font-semibold focus:text-ink"
        >
            Pular para o conteúdo principal
        </a>

        <main id="conteudo-principal" tabindex="-1" class="mx-auto flex min-h-dvh w-full max-w-md flex-col justify-center px-4 py-10 focus:outline-none">
            {{ $slot }}
        </main>

        <x-ui.toast />
    </body>
</html>
