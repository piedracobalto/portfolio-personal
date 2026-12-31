<x-layouts.admin title="Buscar" :section="$section">
    <p class="font-mono text-[0.68rem] uppercase tracking-[0.2em] text-(--accent-text)">Buscador del backoffice</p>
    <h1 class="mt-2 font-serif text-3xl tracking-[-0.015em] text-paper">Buscar contenido</h1>

    <form method="GET" action="{{ route('admin.search.index') }}" class="mt-6 grid gap-4 border border-white/10 p-5 md:grid-cols-12 md:items-end">
        <label class="block md:col-span-4">
            <span class="font-mono text-[0.68rem] uppercase tracking-[0.14em] text-paper/55">Sección</span>
            <select name="section" required data-tom-select class="mt-2 w-full">
                <option value="">Elegí una sección</option>
                @foreach (\App\Enums\Section::cases() as $item)
                    <option value="{{ $item->value }}" @selected(($section?->value ?? request('section')) === $item->value)>{{ $item->label() }}</option>
                @endforeach
            </select>
        </label>
        <label class="block md:col-span-6">
            <span class="font-mono text-[0.68rem] uppercase tracking-[0.14em] text-paper/55">Texto a buscar</span>
            <input type="search" name="q" value="{{ $search }}" maxlength="100" placeholder="Título, resumen, cuerpo o slug…" class="mt-2 w-full rounded border border-white/15 bg-black/20 px-3 py-2 text-sm text-paper outline-none placeholder:text-paper/35 focus:border-(--accent-text)">
        </label>
        <div class="md:col-span-2">
            <button type="submit" class="w-full border border-(--accent-text) bg-(--accent-text) px-4 py-2.5 font-mono text-[0.7rem] uppercase tracking-[0.14em] text-ink transition-colors hover:bg-transparent hover:text-(--accent-text)">
                Buscar
            </button>
        </div>
    </form>

    @if ($section && $search !== '')
        @php
            $posts = $results['posts'];
            $projects = $results['projects'];
            $writings = $results['writings'];
            $total = $posts->count() + $projects->count() + $writings->count();
        @endphp

        <p class="mt-6 font-mono text-[0.7rem] uppercase tracking-[0.12em] text-paper/50">
            {{ $total }} {{ $total === 1 ? 'resultado' : 'resultados' }} en {{ $section->shortLabel() }} para «{{ $search }}»
        </p>

        <div class="mt-4 space-y-8">
            @if ($posts->isNotEmpty())
                <section aria-labelledby="search-posts">
                    <h2 id="search-posts" class="font-mono text-[0.68rem] uppercase tracking-[0.16em] text-(--accent-text)">Blog</h2>
                    <div class="mt-2 border-t border-white/10">
                        @foreach ($posts as $post)
                            <article class="flex flex-wrap items-center justify-between gap-3 border-b border-white/10 py-4">
                                <div>
                                    <p class="font-mono text-[0.62rem] uppercase tracking-[0.12em] text-paper/45">
                                        {{ $section->topicLabel($post->topic) }}
                                        @if ($post->published_at === null) · Borrador @endif
                                    </p>
                                    <h3 class="mt-1 font-serif text-xl text-paper">{{ $post->title }}</h3>
                                </div>
                                <a href="{{ route('admin.posts.edit', ['section' => $section->value, 'post' => $post->getKey()]) }}" class="font-mono text-[0.68rem] uppercase tracking-[0.12em] text-(--accent-text) underline decoration-1 underline-offset-4 hover:text-paper">Editar</a>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif

            @if ($projects->isNotEmpty())
                <section aria-labelledby="search-projects">
                    <h2 id="search-projects" class="font-mono text-[0.68rem] uppercase tracking-[0.16em] text-(--accent-text)">Obras</h2>
                    <div class="mt-2 border-t border-white/10">
                        @foreach ($projects as $project)
                            <article class="flex flex-wrap items-center justify-between gap-3 border-b border-white/10 py-4">
                                <div>
                                    <p class="font-mono text-[0.62rem] uppercase tracking-[0.12em] text-paper/45">
                                        {{ $section->kindLabel($project->kind) }}
                                        @if ($project->published_at === null) · Borrador @endif
                                    </p>
                                    <h3 class="mt-1 font-serif text-xl text-paper">{{ $project->title }}</h3>
                                </div>
                                <a href="{{ route('admin.projects.edit', ['section' => $section->value, 'project' => $project->getKey()]) }}" class="font-mono text-[0.68rem] uppercase tracking-[0.12em] text-(--accent-text) underline decoration-1 underline-offset-4 hover:text-paper">Editar</a>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif

            @if ($section->allowsWritings() && $writings->isNotEmpty())
                <section aria-labelledby="search-writings">
                    <h2 id="search-writings" class="font-mono text-[0.68rem] uppercase tracking-[0.16em] text-(--accent-text)">Publicaciones</h2>
                    <div class="mt-2 border-t border-white/10">
                        @foreach ($writings as $writing)
                            <article class="flex flex-wrap items-center justify-between gap-3 border-b border-white/10 py-4">
                                <div>
                                    <p class="font-mono text-[0.62rem] uppercase tracking-[0.12em] text-paper/45">
                                        {{ $section->kindLabel($writing->kind) }}
                                        @if ($writing->published_at === null) · Borrador @endif
                                    </p>
                                    <h3 class="mt-1 font-serif text-xl text-paper">{{ $writing->title }}</h3>
                                </div>
                                <a href="{{ route('admin.writings.edit', $writing->getKey()) }}" class="font-mono text-[0.68rem] uppercase tracking-[0.12em] text-(--accent-text) underline decoration-1 underline-offset-4 hover:text-paper">Editar</a>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif

            @if ($total === 0)
                <p class="border border-white/10 px-4 py-6 font-mono text-xs text-paper/50">No encontramos contenido con ese texto en esta sección.</p>
            @endif
        </div>
    @endif
</x-layouts.admin>
