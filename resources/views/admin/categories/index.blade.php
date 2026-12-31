<x-layouts.admin :title="'Categorías · '.$section->shortLabel()" :section="$section">
    <p class="font-mono text-[0.68rem] uppercase tracking-[0.2em] text-(--accent-text)">Taxonomía · {{ $section->label() }}</p>
    <h1 class="mt-2 font-serif text-3xl tracking-[-0.015em] text-paper">Categorías y subcategorías</h1>
    <p class="mt-2 max-w-2xl text-sm text-paper/60">El orden se asigna solo: cada categoría o subcategoría nueva queda al final de su grupo. El slug se genera automáticamente si lo dejás vacío.</p>

    @include('admin.partials.section-nav', ['section' => $section])

    @if ($errors->any())
        <ul class="mb-6 space-y-1 border border-red-400/40 bg-red-500/10 px-4 py-3 font-mono text-xs text-red-200">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <section class="border border-white/10 p-5 md:p-6" aria-labelledby="new-category-title">
        <h2 id="new-category-title" class="font-mono text-[0.7rem] uppercase tracking-[0.16em] text-(--accent-text)">Nueva categoría</h2>

        <form method="POST" action="{{ route('admin.categories.store', $section->value) }}" class="mt-5 grid gap-5 md:grid-cols-12 md:items-end">
            @csrf
            <label class="block md:col-span-3">
                <span class="font-mono text-[0.68rem] uppercase tracking-[0.14em] text-paper/55">Fuente</span>
                <select name="source" required data-tom-select data-filter-source class="mt-2 w-full">
                    <option value="">Elegí una fuente</option>
                    @foreach ($sources as $source => $label)
                        <option value="{{ $source }}" @selected(old('source') === $source)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>

            <label class="block md:col-span-3">
                <span class="font-mono text-[0.68rem] uppercase tracking-[0.14em] text-paper/55">Subsección</span>
                <select name="subsection" required data-tom-select data-source-options data-filter-key="source" class="mt-2 w-full">
                    <option value="">Elegí una subsección</option>
                    @foreach ($subsections as $slug => $subsection)
                        <option value="{{ $slug }}" data-source="{{ $subsection['source'] }}" @selected(old('subsection') === $slug)>{{ $subsection['label_with_source'] }}</option>
                    @endforeach
                </select>
            </label>

            <label class="block md:col-span-2">
                <span class="font-mono text-[0.68rem] uppercase tracking-[0.14em] text-paper/55">Nombre (ES) <span class="text-(--accent-text)" aria-hidden="true">*</span></span>
                <input type="text" name="name" value="{{ old('name') }}" required maxlength="255" class="mt-2 w-full rounded border border-white/15 bg-black/20 px-3 py-2 text-sm text-paper outline-none focus:border-(--accent-text)">
            </label>

            <label class="block md:col-span-2">
                <span class="font-mono text-[0.68rem] uppercase tracking-[0.14em] text-paper/55">Nombre (EN)</span>
                <input type="text" name="name_en" value="{{ old('name_en') }}" maxlength="255" class="mt-2 w-full rounded border border-white/15 bg-black/20 px-3 py-2 text-sm text-paper outline-none focus:border-(--accent-text)">
            </label>

            <label class="block md:col-span-2">
                <span class="font-mono text-[0.68rem] uppercase tracking-[0.14em] text-paper/55">Slug</span>
                <input type="text" name="slug" value="{{ old('slug') }}" maxlength="80" class="mt-2 w-full rounded border border-white/15 bg-black/20 px-3 py-2 text-sm text-paper outline-none focus:border-(--accent-text)">
            </label>

            <div class="md:col-span-12">
                <button type="submit" class="border border-(--accent-text) bg-(--accent-text) px-5 py-2.5 font-mono text-[0.72rem] uppercase tracking-[0.16em] text-ink transition-colors hover:bg-transparent hover:text-(--accent-text)">
                    Crear categoría
                </button>
            </div>
        </form>
    </section>

    <div class="mt-8 space-y-5">
        @forelse ($categories as $category)
            @php
                $source = $category->getRawOriginal('source');
                $subsectionSlug = $category->getRawOriginal('subsection');
                $categoryName = $category->getRawOriginal('name');
                $categoryNameEn = $category->getRawOriginal('name_en');
                $categorySlug = $category->getRawOriginal('slug');
            @endphp

            <article class="border border-white/10 p-5 md:p-6" aria-labelledby="category-{{ $category->getKey() }}">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <p class="font-mono text-[0.65rem] uppercase tracking-[0.14em] text-(--accent-text)">
                            {{ $sources[$source] ?? $source }} · {{ $subsections[$subsectionSlug]['label'] ?? $subsectionSlug }} · orden {{ $category->sort_order }}
                        </p>
                        <h2 id="category-{{ $category->getKey() }}" class="mt-1 font-serif text-2xl text-paper">{{ $category->name }}</h2>
                        <p class="mt-1 font-mono text-[0.72rem] text-paper/45">/{{ $categorySlug }}</p>
                    </div>

                    <form method="POST" action="{{ route('admin.categories.destroy', ['section' => $section->value, 'category' => $category->getKey()]) }}" onsubmit="return confirm('¿Eliminar esta categoría?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="font-mono text-[0.68rem] uppercase tracking-[0.12em] text-red-400 underline decoration-1 underline-offset-4 hover:text-red-300">Eliminar categoría</button>
                    </form>
                </div>

                <form method="POST" action="{{ route('admin.categories.update', ['section' => $section->value, 'category' => $category->getKey()]) }}" class="mt-5 grid gap-4 border-t border-white/10 pt-5 md:grid-cols-12 md:items-end">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="source" value="{{ $source }}">
                    <input type="hidden" name="subsection" value="{{ $subsectionSlug }}">

                    <label class="block md:col-span-4">
                        <span class="font-mono text-[0.65rem] uppercase tracking-[0.12em] text-paper/55">Nombre (ES)</span>
                        <input type="text" name="name" value="{{ $categoryName }}" required maxlength="255" class="mt-1.5 w-full rounded border border-white/15 bg-black/20 px-3 py-2 text-sm text-paper outline-none focus:border-(--accent-text)">
                    </label>
                    <label class="block md:col-span-4">
                        <span class="font-mono text-[0.65rem] uppercase tracking-[0.12em] text-paper/55">Nombre (EN)</span>
                        <input type="text" name="name_en" value="{{ $categoryNameEn }}" maxlength="255" class="mt-1.5 w-full rounded border border-white/15 bg-black/20 px-3 py-2 text-sm text-paper outline-none focus:border-(--accent-text)">
                    </label>
                    <label class="block md:col-span-2">
                        <span class="font-mono text-[0.65rem] uppercase tracking-[0.12em] text-paper/55">Slug</span>
                        <input type="text" name="slug" value="{{ $categorySlug }}" maxlength="80" class="mt-1.5 w-full rounded border border-white/15 bg-black/20 px-3 py-2 text-sm text-paper outline-none focus:border-(--accent-text)">
                    </label>
                    <div class="md:col-span-2">
                        <button type="submit" class="w-full border border-(--accent-text) px-3 py-2 font-mono text-[0.68rem] uppercase tracking-[0.12em] text-(--accent-text) transition-colors hover:bg-(--accent-text) hover:text-ink">
                            Guardar
                        </button>
                    </div>
                </form>

                <div class="mt-6 border-t border-white/10 pt-5">
                    <h3 class="font-mono text-[0.68rem] uppercase tracking-[0.14em] text-paper/55">Subcategorías</h3>

                    <div class="mt-3 space-y-3">
                        @forelse ($category->subcategories as $subcategory)
                            <div class="grid gap-3 border border-white/10 bg-black/10 p-3 md:grid-cols-12 md:items-end">
                                <form method="POST" action="{{ route('admin.subcategories.update', ['section' => $section->value, 'category' => $category->getKey(), 'subcategory' => $subcategory->getKey()]) }}" class="contents">
                                    @csrf
                                    @method('PUT')
                                    <label class="block md:col-span-4">
                                        <span class="font-mono text-[0.62rem] uppercase tracking-[0.12em] text-paper/45">Nombre (ES)</span>
                                        <input type="text" name="name" value="{{ $subcategory->getRawOriginal('name') }}" required maxlength="255" class="mt-1 w-full rounded border border-white/15 bg-black/20 px-2.5 py-1.5 text-sm text-paper outline-none focus:border-(--accent-text)">
                                    </label>
                                    <label class="block md:col-span-4">
                                        <span class="font-mono text-[0.62rem] uppercase tracking-[0.12em] text-paper/45">Nombre (EN)</span>
                                        <input type="text" name="name_en" value="{{ $subcategory->getRawOriginal('name_en') }}" maxlength="255" class="mt-1 w-full rounded border border-white/15 bg-black/20 px-2.5 py-1.5 text-sm text-paper outline-none focus:border-(--accent-text)">
                                    </label>
                                    <label class="block md:col-span-2">
                                        <span class="font-mono text-[0.62rem] uppercase tracking-[0.12em] text-paper/45">Slug</span>
                                        <input type="text" name="slug" value="{{ $subcategory->getRawOriginal('slug') }}" maxlength="80" class="mt-1 w-full rounded border border-white/15 bg-black/20 px-2.5 py-1.5 text-sm text-paper outline-none focus:border-(--accent-text)">
                                    </label>
                                    <div class="md:col-span-2">
                                        <button type="submit" class="w-full border border-(--accent-text) px-2 py-1.5 font-mono text-[0.64rem] uppercase tracking-[0.1em] text-(--accent-text) transition-colors hover:bg-(--accent-text) hover:text-ink">Guardar</button>
                                    </div>
                                </form>

                                <form method="POST" action="{{ route('admin.subcategories.destroy', ['section' => $section->value, 'category' => $category->getKey(), 'subcategory' => $subcategory->getKey()]) }}" class="md:col-span-12" onsubmit="return confirm('¿Eliminar esta subcategoría?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-mono text-[0.64rem] uppercase tracking-[0.1em] text-red-400 underline decoration-1 underline-offset-4 hover:text-red-300">Eliminar subcategoría</button>
                                </form>
                            </div>
                        @empty
                            <p class="font-mono text-[0.7rem] text-paper/40">Sin subcategorías todavía.</p>
                        @endforelse
                    </div>

                    <form method="POST" action="{{ route('admin.subcategories.store', ['section' => $section->value, 'category' => $category->getKey()]) }}" class="mt-4 grid gap-3 border-t border-white/10 pt-4 md:grid-cols-12 md:items-end">
                        @csrf
                        <label class="block md:col-span-4">
                            <span class="font-mono text-[0.62rem] uppercase tracking-[0.12em] text-paper/45">Nueva subcategoría (ES)</span>
                            <input type="text" name="name" required maxlength="255" class="mt-1 w-full rounded border border-white/15 bg-black/20 px-2.5 py-1.5 text-sm text-paper outline-none focus:border-(--accent-text)">
                        </label>
                        <label class="block md:col-span-4">
                            <span class="font-mono text-[0.62rem] uppercase tracking-[0.12em] text-paper/45">Nombre (EN)</span>
                            <input type="text" name="name_en" maxlength="255" class="mt-1 w-full rounded border border-white/15 bg-black/20 px-2.5 py-1.5 text-sm text-paper outline-none focus:border-(--accent-text)">
                        </label>
                        <label class="block md:col-span-2">
                            <span class="font-mono text-[0.62rem] uppercase tracking-[0.12em] text-paper/45">Slug</span>
                            <input type="text" name="slug" maxlength="80" class="mt-1 w-full rounded border border-white/15 bg-black/20 px-2.5 py-1.5 text-sm text-paper outline-none focus:border-(--accent-text)">
                        </label>
                        <div class="md:col-span-2">
                            <button type="submit" class="w-full border border-white/20 px-2 py-1.5 font-mono text-[0.64rem] uppercase tracking-[0.1em] text-paper transition-colors hover:border-(--accent-text) hover:text-(--accent-text)">Agregar</button>
                        </div>
                    </form>
                </div>
            </article>
        @empty
            <p class="border border-white/10 px-4 py-6 font-mono text-xs text-paper/50">Todavía no hay categorías en esta sección.</p>
        @endforelse
    </div>
</x-layouts.admin>
