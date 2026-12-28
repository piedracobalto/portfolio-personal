<x-layouts.admin :title="($post->exists ? 'Editar' : 'Nueva').' entrada · '.$section->shortLabel()" :section="$section">
    <p class="font-mono text-[0.68rem] uppercase tracking-[0.2em] text-(--accent-text)">Blog · {{ $section->label() }}</p>
    <h1 class="mt-2 font-serif text-3xl tracking-[-0.015em] text-paper">
        {{ $post->exists ? 'Editar entrada' : 'Nueva entrada' }}
    </h1>

    @include('admin.partials.section-nav', ['section' => $section])

    <form method="POST"
          action="{{ $post->exists ? route('admin.posts.update', [$section->value, $post->getKey()]) : route('admin.posts.store', $section->value) }}"
          class="space-y-8">
        @csrf
        @if ($post->exists)
            @method('PUT')
        @endif

        <div class="grid gap-5 md:grid-cols-3">
            <label class="block">
                <span class="font-mono text-[0.68rem] uppercase tracking-[0.14em] text-paper/55">Tema <span class="text-(--accent-text)" aria-hidden="true">*</span></span>
                <input type="text" name="topic" list="topic-options" value="{{ old('topic', $post->topic) }}" required
                       class="mt-2 w-full rounded border border-white/15 bg-black/20 px-3 py-2 text-sm text-paper outline-none focus:border-(--accent-text)">
                <datalist id="topic-options">
                    @foreach ($topics as $topic)
                        <option value="{{ $topic }}">{{ $section->topicLabel($topic) }}</option>
                    @endforeach
                </datalist>
                @error('topic') <p class="mt-1 font-mono text-[0.7rem] text-red-400">{{ $message }}</p> @enderror
            </label>

            <x-admin.field name="slug" label="Slug (vacío = automático)" :value="$post->slug" />
            <x-admin.field name="sort_order" label="Orden" type="number" :value="$post->sort_order ?? 0" />
        </div>

        <fieldset class="space-y-5 border-t border-white/10 pt-6">
            <legend class="font-mono text-[0.68rem] uppercase tracking-[0.18em] text-(--accent-text)">Español</legend>
            <x-admin.field name="title" label="Título" :value="$post->title" required />
            <x-admin.field name="summary" label="Resumen" type="textarea" :rows="3" :value="$post->summary" required />
            <x-admin.field name="body" label="Cuerpo (Markdown)" type="textarea" :rows="12" :value="$post->body" required />
        </fieldset>

        <fieldset class="space-y-5 border-t border-white/10 pt-6">
            <legend class="font-mono text-[0.68rem] uppercase tracking-[0.18em] text-paper/45">English (opcional)</legend>
            <x-admin.field name="title_en" label="Title" :value="$post->title_en" />
            <x-admin.field name="summary_en" label="Summary" type="textarea" :rows="3" :value="$post->summary_en" />
            <x-admin.field name="body_en" label="Body (Markdown)" type="textarea" :rows="12" :value="$post->body_en" />
        </fieldset>

        <div class="flex flex-wrap items-center justify-between gap-4 border-t border-white/10 pt-6">
            <label class="flex items-center gap-2 font-mono text-[0.7rem] uppercase tracking-[0.12em] text-paper/65">
                <input type="checkbox" name="published" value="1" class="h-4 w-4 accent-(--accent-text)" @checked(old('published', $post->exists && $post->published_at !== null))>
                Publicada
            </label>

            <div class="flex flex-wrap items-center gap-4">
                <a href="{{ route('admin.posts.index', $section->value) }}" class="font-mono text-[0.7rem] uppercase tracking-[0.14em] text-paper/55 hover:text-paper">Cancelar</a>
                <button type="submit" class="border border-(--accent-text) bg-(--accent-text) px-5 py-2.5 font-mono text-[0.72rem] uppercase tracking-[0.16em] text-ink transition-colors hover:bg-transparent hover:text-(--accent-text)">
                    Guardar
                </button>
            </div>
        </div>
    </form>
</x-layouts.admin>
