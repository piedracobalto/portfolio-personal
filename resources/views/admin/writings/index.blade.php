<x-layouts.admin :title="'Publicaciones · '.$section->shortLabel()" :section="$section">
    @php
        $ctx = $subsection ? ['subsection' => $subsection['slug']] : [];
        $heading = $subsection['label'] ?? 'Informes, ensayos y artículos';
    @endphp

    <p class="font-mono text-[0.68rem] uppercase tracking-[0.2em] text-(--accent-text)">
        {{ $subsection ? $subsection['label'].' · '.$section->label() : 'Publicaciones · '.$section->label() }}
    </p>
    <div class="mt-2 flex flex-wrap items-end justify-between gap-4">
        <h1 class="font-serif text-3xl tracking-[-0.015em] text-paper">{{ $heading }}</h1>
        <a href="{{ route('admin.writings.create', $ctx) }}" class="border border-(--accent-text) bg-(--accent-text) px-4 py-2 font-mono text-[0.7rem] uppercase tracking-[0.14em] text-ink transition-colors hover:bg-transparent hover:text-(--accent-text)">
            {{ $subsection ? 'Nueva entrada de '.$subsection['label'] : 'Nueva publicación' }}
        </a>
    </div>

    @include('admin.partials.section-nav', ['section' => $section])

    <form method="GET" action="{{ route('admin.writings.index', $ctx) }}" class="mb-6 flex flex-wrap items-center gap-2" role="search">
        @if ($subsection)
            <input type="hidden" name="subsection" value="{{ $subsection['slug'] }}">
        @endif
        <input type="search" name="q" value="{{ $search ?? '' }}" maxlength="100" placeholder="Filtrar publicaciones…" aria-label="Filtrar publicaciones" class="w-56 rounded border border-white/15 bg-black/20 px-3 py-1.5 font-mono text-[0.72rem] text-paper outline-none placeholder:text-paper/35 focus:border-(--accent-text)">
        <button type="submit" class="font-mono text-[0.68rem] uppercase tracking-[0.12em] text-paper/55 hover:text-paper">Filtrar</button>
        @if (filled($search ?? ''))
            <a href="{{ route('admin.writings.index', $ctx) }}" class="font-mono text-[0.68rem] uppercase tracking-[0.12em] text-paper/45 underline decoration-1 underline-offset-4 hover:text-paper">Limpiar</a>
        @endif
    </form>

    <div class="border-t border-white/10">
        @forelse ($writings as $writing)
            <article class="grid gap-3 border-b border-white/10 py-5 md:grid-cols-12 md:items-center md:gap-6">
                <div class="md:col-span-7">
                    <p class="font-mono text-[0.65rem] uppercase tracking-[0.14em] text-(--accent-text)">
                        {{ $section->kindLabel($writing->kind) }}
                        @if ($writing->published_at === null)
                            · <span class="text-paper/45">Borrador</span>
                        @else
                            · <span class="text-paper/45">{{ $writing->published_at->format('d/m/Y') }}</span>
                        @endif
                    </p>
                    <h2 class="mt-1 font-serif text-xl text-paper">{{ $writing->title }}</h2>
                    <p class="mt-1 font-mono text-[0.7rem] text-paper/45">/{{ $writing->slug }}</p>
                </div>

                <div class="flex flex-wrap items-center gap-x-4 gap-y-2 font-mono text-[0.68rem] uppercase tracking-[0.12em] md:col-span-5 md:justify-end">
                    <a href="{{ route('admin.writings.edit', ['writing' => $writing->getKey()] + $ctx) }}" class="text-(--accent-text) underline decoration-1 underline-offset-4 hover:text-paper">Editar</a>

                    <form method="POST" action="{{ route('admin.writings.toggle', $writing->getKey()) }}">
                        @csrf
                        <button type="submit" class="text-paper/60 underline decoration-1 underline-offset-4 hover:text-paper">
                            {{ $writing->published_at === null ? 'Publicar' : 'Despublicar' }}
                        </button>
                    </form>

                    <form method="POST" action="{{ route('admin.writings.destroy', ['writing' => $writing->getKey()] + $ctx) }}" data-confirm="¿Eliminar esta publicación?">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-400 underline decoration-1 underline-offset-4 hover:text-red-300">Eliminar</button>
                    </form>
                </div>
            </article>
        @empty
            <p class="py-10 font-mono text-xs text-paper/50">Todavía no hay publicaciones.</p>
        @endforelse
    </div>
</x-layouts.admin>
