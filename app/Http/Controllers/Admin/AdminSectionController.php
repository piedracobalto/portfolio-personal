<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Section;
use App\Http\Controllers\Controller;
use App\Models\Base\Category;
use App\Models\Base\Subcategory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

abstract class AdminSectionController extends Controller
{
    protected function section(string $section): Section
    {
        $resolved = Section::tryFrom($section);
        abort_if($resolved === null, 404);

        return $resolved;
    }

    /**
     * @return Collection<int, Category>
     */
    protected function categoriesFor(Section $section, string $source, ?string $subsection = null): Collection
    {
        return $section->categoryModel()::query()
            ->where('source', $source)
            ->when($subsection !== null, fn ($query) => $query->where('subsection', $subsection))
            ->with('subcategories')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    /**
     * @return list<string>
     */
    protected function allowedCategorySlugs(Section $section, string $source, ?string $subsection = null): array
    {
        return $this->categoriesFor($section, $source, $subsection)
            ->pluck('slug')
            ->unique()
            ->values()
            ->all();
    }

    protected function resolveSubcategory(
        Section $section,
        string $source,
        string $categorySlug,
        ?string $subsection,
        ?string $subcategoryId,
    ): ?Subcategory {
        if (blank($subcategoryId)) {
            return null;
        }

        $categoryIds = $section->categoryModel()::query()
            ->where('source', $source)
            ->where('slug', $categorySlug)
            ->when($subsection !== null, fn ($query) => $query->where('subsection', $subsection))
            ->pluck('id');

        if ($categoryIds->isEmpty()) {
            return null;
        }

        return $section->subcategoryModel()::query()
            ->whereKey($subcategoryId)
            ->whereIn('category_id', $categoryIds)
            ->first();
    }

    protected function validateSubcategory(
        Section $section,
        string $source,
        string $categorySlug,
        ?string $subsection,
        ?string $subcategoryId,
    ): ?string {
        if (blank($subcategoryId)) {
            return null;
        }

        $subcategory = $this->resolveSubcategory($section, $source, $categorySlug, $subsection, $subcategoryId);

        if ($subcategory === null) {
            throw ValidationException::withMessages([
                'subcategory_id' => 'La subcategoría no pertenece a la categoría elegida.',
            ]);
        }

        return (string) $subcategory->getKey();
    }

    /**
     * Contexto opcional de subsección (?subsection=slug) para filtrar el CRUD.
     *
     * @return array{slug: string, label: string, source: string, kinds: list<string>}|null
     */
    protected function subsectionContext(Section $section, Request $request, string $source): ?array
    {
        $slug = (string) $request->query('subsection', '');
        if ($slug === '') {
            return null;
        }

        $subsection = $section->subsection($slug);
        abort_if($subsection === null || ($subsection['source'] ?? 'projects') !== $source, 404);

        return ['slug' => $slug] + $subsection;
    }

    /**
     * @param  array{slug: string}|null  $subsection
     * @return array<string, string>
     */
    protected function indexParameters(?array $subsection): array
    {
        return $subsection === null ? [] : ['subsection' => $subsection['slug']];
    }
}
