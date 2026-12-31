<x-layouts.admin :title="'Descargables · '.$section->shortLabel()" :section="$section">
    <p class="font-mono text-[0.68rem] uppercase tracking-[0.2em] text-(--accent-text)">Descargables · {{ $section->label() }}</p>
    <div class="mt-2 flex flex-wrap items-end justify-between gap-4">
        <h1 class="font-serif text-3xl tracking-[-0.015em] text-paper">Archivos descargables</h1>
        <a href="{{ route('admin.downloads.create', $section->value) }}" class="border border-(--accent-text) bg-(--accent-text) px-4 py-2 font-mono text-[0.7rem] uppercase tracking-[0.14em] text-ink transition-colors hover:bg-transparent hover:text-(--accent-text)">
            Nuevo descargable
        </a>
    </div>

    @include('admin.partials.section-nav', ['section' => $section])

    <div class="border-t border-white/10">
        @forelse ($downloads as $downloadable)
            @php
                $bytes = (int) $downloadable->size_bytes;
                $size = $bytes >= 1048576 ? number_format($bytes / 1048576, 1).' MB' : number_format($bytes / 1024, 0).' KB';
            @endphp
            <article class="grid gap-3 border-b border-white/10 py-5 md:grid-cols-12 md:items-center md:gap-6">
                <div class="md:col-span-7">
                    <p class="font-mono text-[0.65rem] uppercase tracking-[0.14em] text-(--accent-text)">
                        {{ $downloadable->format ?: 'archivo' }}
                        @if ($downloadable->version) · v{{ $downloadable->version }} @endif
                        · {{ $size }}
                        · {{ $downloadable->downloads_count }} descargas
                        @if ($downloadable->published_at === null)
                            · <span class="text-paper/45">Borrador</span>
                        @else
                            · <span class="text-paper/45">{{ $downloadable->published_at->format('d/m/Y') }}</span>
                        @endif
                    </p>
                    <h2 class="mt-1 font-serif text-xl text-paper">{{ $downloadable->title }}</h2>
                    <p class="mt-1 font-mono text-[0.7rem] text-paper/45">{{ $downloadable->filename }} · /descarga/{{ $downloadable->getKey() }}</p>
                </div>

                <div class="flex flex-wrap items-center gap-x-4 gap-y-2 font-mono text-[0.68rem] uppercase tracking-[0.12em] md:col-span-5 md:justify-end">
                    <a href="{{ route('admin.downloads.edit', [$section->value, $downloadable->getKey()]) }}" class="text-(--accent-text) underline decoration-1 underline-offset-4 hover:text-paper">Editar</a>

                    <form method="POST" action="{{ route('admin.downloads.toggle', [$section->value, $downloadable->getKey()]) }}">
                        @csrf
                        <button type="submit" class="text-paper/60 underline decoration-1 underline-offset-4 hover:text-paper">
                            {{ $downloadable->published_at === null ? 'Publicar' : 'Despublicar' }}
                        </button>
                    </form>

                    <form method="POST" action="{{ route('admin.downloads.destroy', [$section->value, $downloadable->getKey()]) }}" data-confirm="¿Eliminar este descargable?">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-400 underline decoration-1 underline-offset-4 hover:text-red-300">Eliminar</button>
                    </form>
                </div>
            </article>
        @empty
            <p class="py-10 font-mono text-xs text-paper/50">Todavía no hay descargables en esta sección.</p>
        @endforelse
    </div>
</x-layouts.admin>
