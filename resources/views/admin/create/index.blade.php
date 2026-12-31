<x-layouts.admin title="Crear" :section="$section">
    <p class="font-mono text-[0.68rem] uppercase tracking-[0.2em] text-(--accent-text)">Nuevo contenido</p>
    <h1 class="mt-2 font-serif text-3xl tracking-[-0.015em] text-paper">Crear</h1>
    <p class="mt-2 max-w-2xl text-sm text-paper/60">Elegí la sección, la subsección y la categoría. Después te llevo al formulario que corresponde con todo preseleccionado.</p>

    <section class="mt-8 border border-white/10 p-5 md:p-6" aria-labelledby="create-step-1">
        <h2 id="create-step-1" class="font-mono text-[0.7rem] uppercase tracking-[0.16em] text-(--accent-text)">1 · Sección y subsección</h2>

        <form method="GET" action="{{ route('admin.create.index') }}" class="mt-5 grid gap-5 md:grid-cols-12 md:items-end">
            <label class="block md:col-span-4">
                <span class="font-mono text-[0.68rem] uppercase tracking-[0.14em] text-paper/55">Sección</span>
                <select name="section" required data-tom-select data-filter-section class="mt-2 w-full">
                    <option value="">Elegí una sección</option>
                    @foreach (\App\Enums\Section::cases() as $case)
                        <option value="{{ $case->value }}" @selected(($section?->value ?? request('section')) === $case->value)>{{ $case->shortLabel() }}</option>
                    @endforeach
                </select>
            </label>

            <label class="block md:col-span-5">
                <span class="font-mono text-[0.68rem] uppercase tracking-[0.14em] text-paper/55">Subsección</span>
                <select name="subsection" required data-tom-select data-section-options data-filter-key="section" class="mt-2 w-full">
                    <option value="">Elegí una subsección</option>
                    @foreach ($subsectionOptions as $option)
                        <option value="{{ $option['slug'] }}" data-section="{{ $option['section'] }}" @selected(request('subsection') === $option['slug'])>{{ $option['label'] }}</option>
                    @endforeach
                </select>
            </label>

            <div class="md:col-span-3">
                <button type="submit" class="w-full border border-(--accent-text) bg-(--accent-text) px-4 py-2.5 font-mono text-[0.7rem] uppercase tracking-[0.14em] text-ink transition-colors hover:bg-transparent hover:text-(--accent-text)">
                    Ver categorías
                </button>
            </div>
        </form>
    </section>

    @if ($section && $subsection)
        <section class="mt-6 border border-white/10 p-5 md:p-6" aria-labelledby="create-step-2">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <h2 id="create-step-2" class="font-mono text-[0.7rem] uppercase tracking-[0.16em] text-(--accent-text)">2 · Categoría y subcategoría</h2>
                    <p class="mt-2 font-serif text-xl text-paper">{{ $section->shortLabel() }} <span class="text-paper/40">/</span> {{ $subsection['label'] }}</p>
                </div>
                <a href="{{ route('admin.categories.index', $section->value) }}" class="font-mono text-[0.7rem] uppercase tracking-[0.12em] text-(--accent-text) underline decoration-1 underline-offset-4 hover:text-paper">Gestionar categorías</a>
            </div>

            @if ($categories->isEmpty())
                <p class="mt-5 border border-white/10 bg-black/20 p-4 text-sm text-paper/65">
                    Esta subsección todavía no tiene categorías.
                    <a href="{{ route('admin.categories.index', $section->value) }}" class="text-(--accent-text) underline decoration-1 underline-offset-4">Creá la primera categoría</a>
                    para poder cargar contenido.
                </p>
            @else
                <form method="GET" action="{{ route('admin.create.go') }}" class="mt-5 space-y-5">
                    <input type="hidden" name="section" value="{{ $section->value }}">
                    <input type="hidden" name="subsection" value="{{ $subsection['slug'] }}">

                    <div class="grid gap-5 md:grid-cols-2">
                        <label class="block">
                            <span class="font-mono text-[0.68rem] uppercase tracking-[0.14em] text-paper/55">Categoría <span class="text-(--accent-text)" aria-hidden="true">*</span></span>
                            <select name="category" required data-tom-select data-filter-category class="mt-2 w-full">
                                @foreach ($categories as $category)
                                    <option value="{{ $category->getRawOriginal('slug') }}" @selected(old('category', request('category')) === $category->getRawOriginal('slug'))>{{ $category->name }} ({{ $category->getRawOriginal('slug') }})</option>
                                @endforeach
                            </select>
                            @error('category') <p class="mt-1 font-mono text-[0.7rem] text-red-400">{{ $message }}</p> @enderror
                        </label>

                        <label class="block">
                            <span class="font-mono text-[0.68rem] uppercase tracking-[0.14em] text-paper/55">Subcategoría</span>
                            <select name="subcategory" data-tom-select data-category-options data-filter-key="category" class="mt-2 w-full">
                                <option value="">Sin subcategoría</option>
                                @foreach ($categories as $category)
                                    @foreach ($category->subcategories as $subcategory)
                                        <option value="{{ $subcategory->getKey() }}" data-category="{{ $category->getRawOriginal('slug') }}" @selected(old('subcategory', request('subcategory')) === $subcategory->getKey())>{{ $category->name }} · {{ $subcategory->name }}</option>
                                    @endforeach
                                @endforeach
                            </select>
                            @error('subcategory') <p class="mt-1 font-mono text-[0.7rem] text-red-400">{{ $message }}</p> @enderror
                        </label>
                    </div>

                    <div class="flex flex-wrap items-center gap-4">
                        <button type="submit" class="border border-(--accent-text) bg-(--accent-text) px-5 py-2.5 font-mono text-[0.72rem] uppercase tracking-[0.16em] text-ink transition-colors hover:bg-transparent hover:text-(--accent-text)">
                            Continuar a crear
                        </button>
                        <a href="{{ route('admin.create.index') }}" class="font-mono text-[0.7rem] uppercase tracking-[0.12em] text-paper/55 hover:text-paper">Cambiar sección</a>
                    </div>
                </form>
            @endif
        </section>
    @endif
</x-layouts.admin>
