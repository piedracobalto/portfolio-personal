<x-layouts.admin title="Panel">
    <p class="font-mono text-[0.68rem] uppercase tracking-[0.2em] text-paper/45">Panel de administración</p>
    <div class="mt-2 flex flex-wrap items-end justify-between gap-4">
        <h1 class="font-serif text-3xl tracking-[-0.015em] text-paper">Todas las secciones</h1>
        <div class="flex flex-wrap gap-x-5 gap-y-2 font-mono text-[0.7rem] uppercase tracking-[0.12em]">
            <a href="{{ route('admin.create.index') }}" class="text-(--accent-text) underline decoration-1 underline-offset-4 hover:text-paper">Crear contenido</a>
            <a href="{{ route('admin.settings.edit') }}" class="text-(--accent-text) underline decoration-1 underline-offset-4 hover:text-paper">Ajustes generales</a>
            <a href="{{ route('admin.contacts.index') }}" class="text-(--accent-text) underline decoration-1 underline-offset-4 hover:text-paper">
                Contactos ({{ $unreadContacts ?? 0 }} sin leer)
            </a>
        </div>
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-3">
        @foreach (\App\Enums\Section::cases() as $item)
            @php $stat = $stats[$item->value]; @endphp
            <section class="surface-tinted border border-white/10 p-6" style="--accent: {{ $item->accentVar() }}" aria-labelledby="admin-{{ $item->value }}-title">
                <p class="font-mono text-[0.65rem] uppercase tracking-[0.18em] text-(--accent-text)">{{ $item->label() }}</p>
                <h2 id="admin-{{ $item->value }}-title" class="mt-2 font-serif text-2xl text-paper">{{ $item->shortLabel() }}</h2>

                <dl class="mt-5 space-y-2 font-mono text-xs text-paper/65">
                    <div class="flex justify-between gap-4 border-t border-white/10 pt-2">
                        <dt>Blog</dt>
                        <dd>{{ $stat['published_posts'] }} / {{ $stat['posts'] }} publicadas</dd>
                    </div>
                    <div class="flex justify-between gap-4 border-t border-white/10 pt-2">
                        <dt>Obras</dt>
                        <dd>{{ $stat['published_projects'] }} / {{ $stat['projects'] }} publicadas</dd>
                    </div>
                    @if ($stat['writings'] !== null)
                        <div class="flex justify-between gap-4 border-t border-white/10 pt-2">
                            <dt>Publicaciones</dt>
                            <dd>{{ $stat['published_writings'] }} / {{ $stat['writings'] }} publicadas</dd>
                        </div>
                    @endif
                    <div class="flex justify-between gap-4 border-t border-white/10 pt-2">
                        <dt>Sobre mí</dt>
                        <dd>{{ $stat['blocks'] }} bloques</dd>
                    </div>
                </dl>

                <div class="mt-6 flex flex-wrap gap-x-4 gap-y-2 font-mono text-[0.7rem] uppercase tracking-[0.12em]">
                    <a href="{{ route('admin.posts.index', $item->value) }}" class="text-(--accent-text) underline decoration-1 underline-offset-4 hover:text-paper">Blog</a>
                    <a href="{{ route('admin.projects.index', $item->value) }}" class="text-(--accent-text) underline decoration-1 underline-offset-4 hover:text-paper">Obras</a>
                    @if ($item === \App\Enums\Section::Politics)
                        <a href="{{ route('admin.writings.index') }}" class="text-(--accent-text) underline decoration-1 underline-offset-4 hover:text-paper">Publicaciones</a>
                    @endif
                    <a href="{{ route('admin.profile.edit', $item->value) }}" class="text-(--accent-text) underline decoration-1 underline-offset-4 hover:text-paper">Sobre mí</a>
                    <a href="{{ route('admin.categories.index', $item->value) }}" class="text-(--accent-text) underline decoration-1 underline-offset-4 hover:text-paper">Categorías</a>
                    <a href="{{ route('admin.footer.edit', $item->value) }}" class="text-(--accent-text) underline decoration-1 underline-offset-4 hover:text-paper">Footer</a>
                </div>
            </section>
        @endforeach
    </div>
</x-layouts.admin>
