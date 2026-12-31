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
    @vite(['resources/css/app.css', 'resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="min-h-screen bg-ink text-paper antialiased" style="--accent: {{ $accent }}">
    <header class="border-b border-white/10">
        <div class="h-[2px] w-full bg-(--accent)" aria-hidden="true"></div>
        <div class="mx-auto flex max-w-[1120px] flex-wrap items-center justify-between gap-4 px-6 py-4 md:px-8">
            <a href="{{ route('admin.dashboard') }}" class="font-serif text-lg tracking-[-0.01em] text-paper">
                Pedro Cuomo Ghio <span class="ml-1 font-mono text-[0.65rem] uppercase tracking-[0.16em] text-paper/45">Admin</span>
            </a>

            @auth
                <div class="flex flex-1 flex-wrap items-center justify-end gap-x-6 gap-y-3">
                <nav class="flex flex-wrap items-center gap-x-5 gap-y-2" aria-label="Secciones del admin">
                    <a href="{{ route('admin.create.index') }}"
                       @class([
                           'font-mono text-[0.7rem] uppercase tracking-[0.14em] transition-colors',
                           'text-(--accent-text) underline decoration-2 underline-offset-4' => request()->routeIs('admin.create.*'),
                           'text-paper underline decoration-2 underline-offset-4' => request()->routeIs('admin.create.*') && ! $section,
                           'text-paper/55 hover:text-paper' => ! request()->routeIs('admin.create.*'),
                       ])
                    >Crear</a>
                    @foreach (\App\Enums\Section::cases() as $item)
                        <a href="{{ route('admin.posts.index', $item->value) }}"
                           @class([
                               'font-mono text-[0.7rem] uppercase tracking-[0.14em] transition-colors',
                               'text-(--accent-text) underline decoration-2 underline-offset-4' => $section?->value === $item->value,
                               'text-paper/55 hover:text-paper' => $section?->value !== $item->value,
                           ])
                        >{{ $item->shortLabel() }}</a>
                    @endforeach

                    <a href="{{ route('admin.settings.edit') }}"
                       @class([
                           'font-mono text-[0.7rem] uppercase tracking-[0.14em] transition-colors',
                           'text-paper underline decoration-2 underline-offset-4' => request()->routeIs('admin.settings.*'),
                           'text-paper/55 hover:text-paper' => ! request()->routeIs('admin.settings.*'),
                       ])
                    >Ajustes</a>
                    <a href="{{ route('admin.contacts.index') }}"
                       @class([
                           'font-mono text-[0.7rem] uppercase tracking-[0.14em] transition-colors',
                           'text-paper underline decoration-2 underline-offset-4' => request()->routeIs('admin.contacts.*'),
                           'text-paper/55 hover:text-paper' => ! request()->routeIs('admin.contacts.*'),
                       ])
                    >Contactos</a>

                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="font-mono text-[0.7rem] uppercase tracking-[0.14em] text-paper/45 transition-colors hover:text-paper">
                            Salir
                        </button>
                    </form>
                </nav>

                <form method="GET" action="{{ route('admin.search.index') }}" class="flex items-center gap-2" role="search">
                    @if ($section)
                        <input type="hidden" name="section" value="{{ $section->value }}">
                    @else
                        <select name="section" aria-label="Sección a buscar" class="border border-white/15 bg-black/20 px-2 py-1.5 font-mono text-[0.7rem] text-paper outline-none focus:border-(--accent-text)">
                            @foreach (\App\Enums\Section::cases() as $item)
                                <option value="{{ $item->value }}" @selected(request('section') === $item->value)>{{ $item->shortLabel() }}</option>
                            @endforeach
                        </select>
                    @endif
                    <input type="search" name="q" value="{{ request('q') }}" maxlength="100" placeholder="Buscar…" aria-label="Buscar contenido" class="w-32 border border-white/15 bg-black/20 px-2 py-1.5 font-mono text-[0.7rem] text-paper outline-none placeholder:text-paper/35 focus:border-(--accent-text)">
                    <button type="submit" class="font-mono text-[0.7rem] uppercase tracking-[0.12em] text-paper/55 transition-colors hover:text-paper">Buscar</button>
                </form>
                </div>
            @endauth
        </div>
    </header>

    <main class="mx-auto max-w-[1120px] px-6 py-10 md:px-8">
        @if (session('status'))
            <p class="mb-6 border border-(--accent-text)/40 bg-(--accent)/10 px-4 py-3 font-mono text-xs text-paper">
                {{ session('status') }}
            </p>
        @endif

        @if (session('error'))
            <p class="mb-6 border border-red-400/40 bg-red-500/10 px-4 py-3 font-mono text-xs text-red-200">
                {{ session('error') }}
            </p>
        @endif

        {{ $slot }}
    </main>
</body>
</html>
