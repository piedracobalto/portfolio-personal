<x-layouts.admin :title="'Blog · '.$section->shortLabel()" :section="$section">
    <p class="font-mono text-[0.68rem] uppercase tracking-[0.2em] text-(--accent-text)">Blog · {{ $section->label() }}</p>
    <div class="mt-2 flex flex-wrap items-end justify-between gap-4">
        <h1 class="font-serif text-3xl tracking-[-0.015em] text-paper">Entradas del blog</h1>
        <a href="{{ route('admin.posts.create', $section->value) }}" class="border border-(--accent-text) bg-(--accent-text) px-4 py-2 font-mono text-[0.7rem] uppercase tracking-[0.14em] text-ink transition-colors hover:bg-transparent hover:text-(--accent-text)">
            Nueva entrada
        </a>
    </div>

    @include('admin.partials.section-nav', ['section' => $section])

    <form method="GET" action="{{ route('admin.posts.index', $section->value) }}" class="mb-6 flex flex-wrap items-center gap-2" role="search">
        <input type="search" name="q" value="{{ $search ?? '' }}" maxlength="100" placeholder="Filtrar entradas…" aria-label="Filtrar entradas" class="w-56 rounded border border-white/15 bg-black/20 px-3 py-1.5 font-mono text-[0.72rem] text-paper outline-none placeholder:text-paper/35 focus:border-(--accent-text)">
        <button type="submit" class="font-mono text-[0.68rem] uppercase tracking-[0.12em] text-paper/55 hover:text-paper">Filtrar</button>
        @if (filled($search ?? ''))
            <a href="{{ route('admin.posts.index', $section->value) }}" class="font-mono text-[0.68rem] uppercase tracking-[0.12em] text-paper/45 underline decoration-1 underline-offset-4 hover:text-paper">Limpiar</a>
        @endif
    </form>

    <div class="border-t border-white/10">
        @forelse ($posts as $post)
            <article class="grid gap-3 border-b border-white/10 py-5 md:grid-cols-12 md:items-center md:gap-6">
                <div class="md:col-span-7">
                    <p class="font-mono text-[0.65rem] uppercase tracking-[0.14em] text-(--accent-text)">
                        {{ $section->topicLabel($post->topic) }}
                        @if ($post->published_at === null)
                            · <span class="text-paper/45">Borrador</span>
                        @else
                            · <span class="text-paper/45">{{ $post->published_at->format('d/m/Y') }}</span>
                        @endif
                    </p>
                    <h2 class="mt-1 font-serif text-xl text-paper">{{ $post->title }}</h2>
                    <p class="mt-1 font-mono text-[0.7rem] text-paper/45">/{{ $post->slug }}</p>
                </div>

                <div class="flex flex-wrap items-center gap-x-4 gap-y-2 font-mono text-[0.68rem] uppercase tracking-[0.12em] md:col-span-5 md:justify-end">
                    <a href="{{ route('admin.posts.edit', [$section->value, $post->getKey()]) }}" class="text-(--accent-text) underline decoration-1 underline-offset-4 hover:text-paper">Editar</a>

                    <form method="POST" action="{{ route('admin.posts.toggle', [$section->value, $post->getKey()]) }}">
                        @csrf
                        <button type="submit" class="text-paper/60 underline decoration-1 underline-offset-4 hover:text-paper">
                            {{ $post->published_at === null ? 'Publicar' : 'Despublicar' }}
                        </button>
                    </form>

                    <form method="POST" action="{{ route('admin.posts.destroy', [$section->value, $post->getKey()]) }}" data-confirm="¿Eliminar esta entrada?">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-400 underline decoration-1 underline-offset-4 hover:text-red-300">Eliminar</button>
                    </form>
                </div>
            </article>
        @empty
            <p class="py-10 font-mono text-xs text-paper/50">Todavía no hay entradas en esta sección.</p>
        @endforelse
    </div>
</x-layouts.admin>
