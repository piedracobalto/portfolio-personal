<x-layouts.admin :title="($project->exists ? 'Editar' : 'Nueva').' obra · '.$section->shortLabel()" :section="$section">
    @php
        $ctx = $subsection ? ['subsection' => $subsection['slug']] : [];
        $kinds = $subsection ? array_intersect_key($section->kinds(), array_flip($subsection['kinds'])) : $section->kinds();
        $selectedKind = old('kind', $project->kind ?: array_key_first($kinds));
    @endphp

    <p class="font-mono text-[0.68rem] uppercase tracking-[0.2em] text-(--accent-text)">
        {{ $subsection ? $subsection['label'].' · '.$section->label() : 'Obras · '.$section->label() }}
    </p>
    <h1 class="mt-2 font-serif text-3xl tracking-[-0.015em] text-paper">
        {{ $project->exists ? 'Editar obra' : ($subsection ? 'Nueva entrada de '.$subsection['label'] : 'Nueva obra') }}
    </h1>

    @include('admin.partials.section-nav', ['section' => $section])

    <form method="POST"
          action="{{ $project->exists ? route('admin.projects.update', ['section' => $section->value, 'project' => $project->getKey()] + $ctx) : route('admin.projects.store', ['section' => $section->value] + $ctx) }}"
          class="space-y-8">
        @csrf
        @if ($project->exists)
            @method('PUT')
        @endif

        <div class="grid gap-5 md:grid-cols-4">
            <label class="block">
                <span class="font-mono text-[0.68rem] uppercase tracking-[0.14em] text-paper/55">Tipo <span class="text-(--accent-text)" aria-hidden="true">*</span></span>
                <select name="kind" required class="mt-2 w-full rounded border border-white/15 bg-black/20 px-3 py-2 text-sm text-paper outline-none focus:border-(--accent-text)">
                    @foreach ($kinds as $kind => $label)
                        <option value="{{ $kind }}" @selected($selectedKind === $kind)>{{ $label }} ({{ $kind }})</option>
                    @endforeach
                </select>
                @error('kind') <p class="mt-1 font-mono text-[0.7rem] text-red-400">{{ $message }}</p> @enderror
            </label>

            <x-admin.field name="slug" label="Slug (vacío = automático)" :value="$project->slug" />
            <x-admin.field name="year" label="Año" type="number" :value="$project->year" />
            <x-admin.field name="sort_order" label="Orden" type="number" :value="$project->sort_order ?? 0" />
        </div>

        <div class="grid gap-5 md:grid-cols-2">
            <x-admin.field name="role" label="Rol (ES)" :value="$project->role" />
            <x-admin.field name="role_en" label="Role (EN)" :value="$project->role_en" />
        </div>

        <fieldset class="space-y-5 border-t border-white/10 pt-6">
            <legend class="font-mono text-[0.68rem] uppercase tracking-[0.18em] text-(--accent-text)">Español</legend>
            <x-admin.field name="title" label="Título" :value="$project->title" required />
            <x-admin.field name="summary" label="Resumen" type="textarea" :rows="3" :value="$project->summary" required />
            <x-admin.field name="body" label="Cuerpo (Markdown)" type="textarea" :rows="12" :value="$project->body" required />
        </fieldset>

        <fieldset class="space-y-5 border-t border-white/10 pt-6">
            <legend class="font-mono text-[0.68rem] uppercase tracking-[0.18em] text-paper/45">English (opcional)</legend>
            <x-admin.field name="title_en" label="Title" :value="$project->title_en" />
            <x-admin.field name="summary_en" label="Summary" type="textarea" :rows="3" :value="$project->summary_en" />
            <x-admin.field name="body_en" label="Body (Markdown)" type="textarea" :rows="12" :value="$project->body_en" />
        </fieldset>

        <div class="flex flex-wrap items-center justify-between gap-4 border-t border-white/10 pt-6">
            <label class="flex items-center gap-2 font-mono text-[0.7rem] uppercase tracking-[0.12em] text-paper/65">
                <input type="checkbox" name="published" value="1" class="h-4 w-4 accent-(--accent-text)" @checked(old('published', $project->exists && $project->published_at !== null))>
                Publicada
            </label>

            <div class="flex flex-wrap items-center gap-4">
                <a href="{{ route('admin.projects.index', ['section' => $section->value] + $ctx) }}" class="font-mono text-[0.7rem] uppercase tracking-[0.14em] text-paper/55 hover:text-paper">Cancelar</a>
                <button type="submit" class="border border-(--accent-text) bg-(--accent-text) px-5 py-2.5 font-mono text-[0.72rem] uppercase tracking-[0.16em] text-ink transition-colors hover:bg-transparent hover:text-(--accent-text)">
                    Guardar
                </button>
            </div>
        </div>
    </form>
</x-layouts.admin>
