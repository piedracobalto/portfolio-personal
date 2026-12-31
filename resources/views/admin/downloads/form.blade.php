<x-layouts.admin :title="($downloadable->exists ? 'Editar' : 'Nuevo').' descargable · '.$section->shortLabel()" :section="$section">
    <p class="font-mono text-[0.68rem] uppercase tracking-[0.2em] text-(--accent-text)">Descargables · {{ $section->label() }}</p>
    <h1 class="mt-2 font-serif text-3xl tracking-[-0.015em] text-paper">
        {{ $downloadable->exists ? 'Editar descargable' : 'Nuevo descargable' }}
    </h1>

    @include('admin.partials.section-nav', ['section' => $section])

    <form method="POST"
          action="{{ $downloadable->exists ? route('admin.downloads.update', [$section->value, $downloadable->getKey()]) : route('admin.downloads.store', $section->value) }}"
          enctype="multipart/form-data"
          class="max-w-3xl space-y-6">
        @csrf
        @if ($downloadable->exists)
            @method('PUT')
        @endif

        <x-admin.field name="title" label="Título" :value="$downloadable->title" required />
        <x-admin.field name="description" label="Descripción" type="textarea" :rows="3" :value="$downloadable->description" />

        <div class="grid gap-5 md:grid-cols-3">
            <x-admin.field name="filename" label="Nombre del archivo" :value="$downloadable->filename" />
            <x-admin.field name="version" label="Versión" :value="$downloadable->version" />
            <x-admin.field name="format" label="Formato (PDF, VST3, ZIP…)" :value="$downloadable->format" />
        </div>

        <label class="block">
            <span class="font-mono text-[0.68rem] uppercase tracking-[0.14em] text-paper/55">
                Archivo @if (! $downloadable->exists) <span class="text-(--accent-text)" aria-hidden="true">*</span> @endif
                <span class="normal-case tracking-normal text-paper/40">(máx. 50 MB{{ $downloadable->exists ? ' · dejar vacío para conservar el actual' : '' }})</span>
            </span>
            <input type="file" name="file" @required(! $downloadable->exists)
                   class="mt-2 w-full rounded border border-white/15 bg-black/20 px-3 py-2 text-sm text-paper file:mr-3 file:border-0 file:bg-(--accent-text) file:px-3 file:py-1 file:font-mono file:text-[0.68rem] file:uppercase file:text-ink">
            @if ($downloadable->exists)
                <span class="mt-1 block font-mono text-[0.68rem] text-paper/45">Actual: {{ $downloadable->filename }} · {{ $downloadable->disk }}</span>
            @endif
            @error('file') <p class="mt-1 font-mono text-[0.7rem] text-red-400">{{ $message }}</p> @enderror
        </label>

        <div class="flex flex-wrap items-center justify-between gap-4 border-t border-white/10 pt-6">
            <label class="flex items-center gap-2 font-mono text-[0.7rem] uppercase tracking-[0.12em] text-paper/65">
                <input type="checkbox" name="published" value="1" class="h-4 w-4 accent-(--accent-text)" @checked(old('published', $downloadable->exists && $downloadable->published_at !== null))>
                Publicado
            </label>

            <div class="flex flex-wrap items-center gap-4">
                <a href="{{ route('admin.downloads.index', $section->value) }}" class="font-mono text-[0.7rem] uppercase tracking-[0.14em] text-paper/55 hover:text-paper">Cancelar</a>
                <button type="submit" class="border border-(--accent-text) bg-(--accent-text) px-5 py-2.5 font-mono text-[0.72rem] uppercase tracking-[0.16em] text-ink transition-colors hover:bg-transparent hover:text-(--accent-text)">
                    Guardar
                </button>
            </div>
        </div>
    </form>
</x-layouts.admin>
