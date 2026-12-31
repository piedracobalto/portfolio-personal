@php
    $currentCategory = (string) old($categoryField, $selectedCategory ?: $categories->first()?->getRawOriginal('slug'));
    $currentSubcategory = (string) old('subcategory_id', $selectedSubcategory);
@endphp

<div class="grid gap-5 md:grid-cols-2">
    <label class="block">
        <span class="font-mono text-[0.68rem] uppercase tracking-[0.14em] text-paper/55">{{ $categoryLabel }} <span class="text-(--accent-text)" aria-hidden="true">*</span></span>
        @if ($categories->isEmpty())
            <p class="mt-2 border border-white/10 bg-black/20 px-3 py-2 text-sm text-paper/60">
                No hay categorías en esta subsección.
                <a href="{{ route('admin.categories.index', $section->value) }}" class="text-(--accent-text) underline decoration-1 underline-offset-4">Crear una categoría</a>.
            </p>
        @else
            <select name="{{ $categoryField }}" required data-tom-select data-filter-category class="mt-2 w-full">
                @foreach ($categories as $category)
                    @php $categorySlug = $category->getRawOriginal('slug'); @endphp
                    <option value="{{ $categorySlug }}" @selected($currentCategory === $categorySlug)>{{ $category->name }} ({{ $categorySlug }})</option>
                @endforeach
            </select>
        @endif
        @error($categoryField) <p class="mt-1 font-mono text-[0.7rem] text-red-400">{{ $message }}</p> @enderror
    </label>

    <label class="block">
        <span class="font-mono text-[0.68rem] uppercase tracking-[0.14em] text-paper/55">Subcategoría</span>
        <select name="subcategory_id" data-tom-select data-category-options data-filter-key="category" class="mt-2 w-full">
            <option value="">Sin subcategoría</option>
            @foreach ($categories as $category)
                @foreach ($category->subcategories as $subcategory)
                    <option value="{{ $subcategory->getKey() }}" data-category="{{ $category->getRawOriginal('slug') }}" @selected($currentSubcategory === (string) $subcategory->getKey())>{{ $category->name }} · {{ $subcategory->name }}</option>
                @endforeach
            @endforeach
        </select>
        @error('subcategory_id') <p class="mt-1 font-mono text-[0.7rem] text-red-400">{{ $message }}</p> @enderror
    </label>
</div>
