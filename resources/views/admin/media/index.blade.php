<x-layouts.admin :title="'Media · '.$section->shortLabel()" :section="$section">
    <p class="font-mono text-[0.68rem] uppercase tracking-[0.2em] text-(--accent-text)">Media · {{ $section->label() }}</p>
    <h1 class="mt-2 font-serif text-3xl tracking-[-0.015em] text-paper">Biblioteca de imágenes</h1>

    @include('admin.partials.section-nav', ['section' => $section])

    <form method="POST" action="{{ route('admin.media.store', $section->value) }}" enctype="multipart/form-data" class="space-y-5 border border-white/10 p-5">
        @csrf
        <h2 class="font-serif text-xl text-paper">Subir imagen</h2>

        <div class="grid gap-5 md:grid-cols-3">
            <label class="block">
                <span class="font-mono text-[0.68rem] uppercase tracking-[0.14em] text-paper/55">Archivo (JPG, PNG, WebP · máx. 5 MB) <span class="text-(--accent-text)" aria-hidden="true">*</span></span>
                <input type="file" name="image" accept="image/jpeg,image/png,image/webp" required
                       class="mt-2 w-full rounded border border-white/15 bg-black/20 px-3 py-2 text-sm text-paper file:mr-3 file:border-0 file:bg-(--accent-text) file:px-3 file:py-1 file:font-mono file:text-[0.68rem] file:uppercase file:text-ink">
                @error('image') <p class="mt-1 font-mono text-[0.7rem] text-red-400">{{ $message }}</p> @enderror
            </label>

            <x-admin.field name="name" label="Nombre (opcional)" />
            <x-admin.field name="alt_text" label="Texto alternativo (alt)" required />
        </div>

        <button type="submit" class="border border-(--accent-text) bg-(--accent-text) px-5 py-2.5 font-mono text-[0.72rem] uppercase tracking-[0.16em] text-ink transition-colors hover:bg-transparent hover:text-(--accent-text)">
            Subir imagen
        </button>
    </form>

    <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($media as $item)
            <article class="border border-white/10 p-4">
                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($item->path) }}"
                     alt="{{ $item->alt_text }}"
                     class="aspect-[4/3] w-full border border-white/10 object-cover">
                <p class="mt-3 font-serif text-lg text-paper">{{ $item->name }}</p>
                <p class="mt-1 font-mono text-[0.68rem] text-paper/50">alt: {{ $item->alt_text }}</p>
                <p class="mt-1 font-mono text-[0.65rem] text-paper/40">
                    {{ $item->width ? $item->width.'×'.$item->height.' · ' : '' }}{{ number_format(($item->size_bytes ?? 0) / 1024, 0) }} KB
                </p>

                <form method="POST" action="{{ route('admin.media.destroy', [$section->value, $item->getKey()]) }}" data-confirm="¿Eliminar esta imagen?" class="mt-3 border-t border-white/10 pt-3">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="font-mono text-[0.68rem] uppercase tracking-[0.12em] text-red-400 hover:text-red-300">Eliminar</button>
                </form>
            </article>
        @empty
            <p class="font-mono text-xs text-paper/50">Todavía no hay imágenes en esta sección.</p>
        @endforelse
    </div>
</x-layouts.admin>
