<x-layouts.admin :title="'Sobre mí · '.$section->shortLabel()" :section="$section">
    <p class="font-mono text-[0.68rem] uppercase tracking-[0.2em] text-(--accent-text)">Sobre mí · {{ $section->label() }}</p>
    <h1 class="mt-2 font-serif text-3xl tracking-[-0.015em] text-paper">Perfil de la sección</h1>

    @include('admin.partials.section-nav', ['section' => $section])

    <form method="POST" action="{{ route('admin.profile.update', $section->value) }}" class="space-y-6 border-b border-white/10 pb-10">
        @csrf
        @method('PUT')

        <div class="grid gap-5 md:grid-cols-2">
            <x-admin.field name="headline" label="Headline (ES)" :value="$profile?->headline" required />
            <x-admin.field name="headline_en" label="Headline (EN)" :value="$profile?->getRawOriginal('headline_en')" />
            <x-admin.field name="summary" label="Resumen (ES)" type="textarea" :rows="4" :value="$profile?->summary" required />
            <x-admin.field name="summary_en" label="Summary (EN)" type="textarea" :rows="4" :value="$profile?->getRawOriginal('summary_en')" />
        </div>

        <button type="submit" class="border border-(--accent-text) bg-(--accent-text) px-5 py-2.5 font-mono text-[0.72rem] uppercase tracking-[0.16em] text-ink transition-colors hover:bg-transparent hover:text-(--accent-text)">
            Guardar perfil
        </button>
    </form>

    <section class="mt-10" aria-labelledby="blocks-title">
        <h2 id="blocks-title" class="font-serif text-2xl text-paper">Bloques del “Sobre mí”</h2>
        <p class="mt-1 font-mono text-[0.7rem] text-paper/45">Se muestran en el orden de la lista. El kicker define además la ubicación de algunos bloques (Experiencia y Stack en Desarrollo).</p>

        <div class="mt-6 space-y-6">
            @forelse ($profile?->blocks ?? [] as $block)
                <article class="border border-white/10 bg-black/15 p-5">
                    <form method="POST" action="{{ route('admin.profile.blocks.update', [$section->value, $block->getKey()]) }}" class="space-y-5">
                        @csrf
                        @method('PUT')

                        <div class="grid gap-5 md:grid-cols-2">
                            <x-admin.field name="kicker" label="Kicker (ES)" :value="$block->kicker" />
                            <x-admin.field name="kicker_en" label="Kicker (EN)" :value="$block->getRawOriginal('kicker_en')" />
                            <x-admin.field name="title" label="Título (ES)" :value="$block->title" />
                            <x-admin.field name="title_en" label="Title (EN)" :value="$block->getRawOriginal('title_en')" />
                            <x-admin.field name="body" label="Cuerpo (ES, Markdown)" type="textarea" :rows="6" :value="$block->body" required />
                            <x-admin.field name="body_en" label="Body (EN, Markdown)" type="textarea" :rows="6" :value="$block->getRawOriginal('body_en')" />
                        </div>

                        <button type="submit" class="border border-(--accent-text) px-4 py-2 font-mono text-[0.68rem] uppercase tracking-[0.14em] text-(--accent-text) transition-colors hover:bg-(--accent-text) hover:text-ink">
                            Guardar bloque
                        </button>
                    </form>

                    <div class="mt-4 flex flex-wrap items-center gap-3 border-t border-white/10 pt-3">
                        <form method="POST" action="{{ route('admin.profile.blocks.move', [$section->value, $block->getKey()]) }}">
                            @csrf
                            <input type="hidden" name="direction" value="up">
                            <button type="submit" class="font-mono text-[0.68rem] uppercase tracking-[0.12em] text-paper/55 hover:text-paper" @disabled($loop->first)>Subir ↑</button>
                        </form>

                        <form method="POST" action="{{ route('admin.profile.blocks.move', [$section->value, $block->getKey()]) }}">
                            @csrf
                            <input type="hidden" name="direction" value="down">
                            <button type="submit" class="font-mono text-[0.68rem] uppercase tracking-[0.12em] text-paper/55 hover:text-paper" @disabled($loop->last)>Bajar ↓</button>
                        </form>

                        <form method="POST" action="{{ route('admin.profile.blocks.destroy', [$section->value, $block->getKey()]) }}" onsubmit="return confirm('¿Eliminar este bloque?');" class="ml-auto">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="font-mono text-[0.68rem] uppercase tracking-[0.12em] text-red-400 hover:text-red-300">Eliminar</button>
                        </form>
                    </div>
                </article>
            @empty
                <p class="font-mono text-xs text-paper/50">Todavía no hay bloques.</p>
            @endforelse
        </div>

        <form method="POST" action="{{ route('admin.profile.blocks.store', $section->value) }}" class="mt-8 space-y-5 border border-white/10 border-dashed p-5">
            @csrf
            <h3 class="font-serif text-xl text-paper">Agregar bloque</h3>

            <div class="grid gap-5 md:grid-cols-2">
                <x-admin.field name="kicker" label="Kicker (ES)" />
                <x-admin.field name="kicker_en" label="Kicker (EN)" />
                <x-admin.field name="title" label="Título (ES)" />
                <x-admin.field name="title_en" label="Title (EN)" />
                <x-admin.field name="body" label="Cuerpo (ES, Markdown)" type="textarea" :rows="5" required />
                <x-admin.field name="body_en" label="Body (EN, Markdown)" type="textarea" :rows="5" />
            </div>

            <button type="submit" class="border border-(--accent-text) bg-(--accent-text) px-5 py-2.5 font-mono text-[0.72rem] uppercase tracking-[0.16em] text-ink transition-colors hover:bg-transparent hover:text-(--accent-text)">
                Agregar bloque
            </button>
        </form>
    </section>
</x-layouts.admin>
