@props(['title' => 'Admin', 'section' => null])

@php
    $accent = $section?->accentVar() ?? 'var(--color-paper)';
@endphp

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <meta name="theme-color" content="#16151A">
    <title>{{ $title }} · Admin — Pedro Cuomo Ghio</title>
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen bg-ink text-paper antialiased" style="--accent: {{ $accent }}">
    <header class="border-b border-white/10">
        <div class="h-[2px] w-full bg-(--accent)" aria-hidden="true"></div>
        <div class="mx-auto flex max-w-[1120px] flex-wrap items-center justify-between gap-4 px-6 py-4 md:px-8">
            <a href="{{ route('admin.dashboard') }}" class="font-serif text-lg tracking-[-0.01em] text-paper">
                Pedro Cuomo Ghio <span class="ml-1 font-mono text-[0.65rem] uppercase tracking-[0.16em] text-paper/45">Admin</span>
            </a>

            @auth
                <nav class="flex flex-wrap items-center gap-x-5 gap-y-2" aria-label="Secciones del admin">
                    @foreach (\App\Enums\Section::cases() as $item)
                        <a href="{{ route('admin.posts.index', $item->value) }}"
                           @class([
                               'font-mono text-[0.7rem] uppercase tracking-[0.14em] transition-colors',
                               'text-(--accent-text) underline decoration-2 underline-offset-4' => $section?->value === $item->value,
                               'text-paper/55 hover:text-paper' => $section?->value !== $item->value,
                           ])
                        >{{ $item->shortLabel() }}</a>
                    @endforeach

                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="font-mono text-[0.7rem] uppercase tracking-[0.14em] text-paper/45 transition-colors hover:text-paper">
                            Salir
                        </button>
                    </form>
                </nav>
            @endauth
        </div>
    </header>

    <main class="mx-auto max-w-[1120px] px-6 py-10 md:px-8">
        @if (session('status'))
            <p class="mb-6 border border-(--accent-text)/40 bg-(--accent)/10 px-4 py-3 font-mono text-xs text-paper">
                {{ session('status') }}
            </p>
        @endif

        {{ $slot }}
    </main>
</body>
</html>
