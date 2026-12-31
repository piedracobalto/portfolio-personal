<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Section;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CategoryController extends AdminSectionController
{
    private const SOURCES = [
        'projects' => 'Obras',
        'posts' => 'Blog',
        'writings' => 'Publicaciones',
    ];

    public function index(string $section): View
    {
        $resolved = $this->section($section);
        $categories = $resolved->categoryModel()::query()
            ->with('subcategories')
            ->orderBy('source')
            ->orderBy('subsection')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.categories.index', [
            'section' => $resolved,
            'categories' => $categories,
            'sources' => $this->sourcesFor($resolved),
            'subsections' => $this->subsectionOptions($resolved),
        ]);
    }

    public function store(string $section, Request $request): RedirectResponse
    {
        $resolved = $this->section($section);
        $data = $this->validatedCategory($resolved, $request);
        $model = $resolved->categoryModel();

        $maxOrder = $model::query()
            ->where('source', $data['source'])
            ->where('subsection', $data['subsection'])
            ->max('sort_order');
        $data['sort_order'] = $maxOrder === null ? 0 : (int) $maxOrder + 1;

        $model::query()->create($data);

        return redirect()->route('admin.categories.index', $resolved->value)
            ->with('status', 'Categoría creada.');
    }

    public function update(string $section, string $category, Request $request): RedirectResponse
    {
        $resolved = $this->section($section);
        $record = $resolved->categoryModel()::query()->findOrFail($category);
        $data = $this->validatedCategory($resolved, $request, $record);
        unset($data['source'], $data['subsection']);

        $oldSlug = (string) $record->getRawOriginal('slug');
        $newSlug = (string) $data['slug'];

        $resolved->categoryModel()::query()->getConnection()->transaction(function () use ($resolved, $record, $data, $oldSlug, $newSlug): void {
            $record->update($data);

            if ($oldSlug !== $newSlug) {
                $this->syncContentSlug($resolved, (string) $record->getRawOriginal('source'), $oldSlug, $newSlug);
            }
        });

        return redirect()->route('admin.categories.index', $resolved->value)
            ->with('status', 'Categoría actualizada.');
    }

    public function destroy(string $section, string $category): RedirectResponse
    {
        $resolved = $this->section($section);
        $record = $resolved->categoryModel()::query()->findOrFail($category);

        if ($record->subcategories()->exists()) {
            return redirect()->route('admin.categories.index', $resolved->value)
                ->with('error', 'No se puede eliminar una categoría que todavía tiene subcategorías. Eliminá primero sus subcategorías.');
        }

        if ($this->contentUsingCategory($resolved, $record) > 0) {
            return redirect()->route('admin.categories.index', $resolved->value)
                ->with('error', 'No se puede eliminar una categoría que tiene contenido asociado. Cambiá o eliminá primero esas entradas.');
        }

        $record->delete();

        return redirect()->route('admin.categories.index', $resolved->value)
            ->with('status', 'Categoría eliminada.');
    }

    public function storeSubcategory(string $section, string $category, Request $request): RedirectResponse
    {
        $resolved = $this->section($section);
        $parent = $resolved->categoryModel()::query()->findOrFail($category);
        $data = $this->validatedSubcategory($resolved, $parent, $request);

        $maxOrder = $parent->subcategories()->max('sort_order');
        $data['sort_order'] = $maxOrder === null ? 0 : (int) $maxOrder + 1;

        $parent->subcategories()->create($data);

        return redirect()->route('admin.categories.index', $resolved->value)
            ->with('status', 'Subcategoría creada.');
    }

    public function updateSubcategory(string $section, string $category, string $subcategory, Request $request): RedirectResponse
    {
        $resolved = $this->section($section);
        $parent = $resolved->categoryModel()::query()->findOrFail($category);
        $record = $parent->subcategories()->findOrFail($subcategory);
        $record->update($this->validatedSubcategory($resolved, $parent, $request, $record));

        return redirect()->route('admin.categories.index', $resolved->value)
            ->with('status', 'Subcategoría actualizada.');
    }

    public function destroySubcategory(string $section, string $category, string $subcategory): RedirectResponse
    {
        $resolved = $this->section($section);
        $parent = $resolved->categoryModel()::query()->findOrFail($category);
        $record = $parent->subcategories()->findOrFail($subcategory);

        if ($this->contentUsingSubcategory($resolved, $record) > 0) {
            return redirect()->route('admin.categories.index', $resolved->value)
                ->with('error', 'No se puede eliminar una subcategoría que tiene contenido asociado. Cambiá o eliminá primero esas entradas.');
        }

        $record->delete();

        return redirect()->route('admin.categories.index', $resolved->value)
            ->with('status', 'Subcategoría eliminada.');
    }

    /**
     * @return array<string, string>
     */
    private function sourcesFor(Section $section): array
    {
        return array_filter(
            self::SOURCES,
            fn (string $label, string $source): bool => $source !== 'writings' || $section->allowsWritings(),
            ARRAY_FILTER_USE_BOTH,
        );
    }

    /**
     * @return array<string, array{label: string, source: string, label_with_source: string}>
     */
    private function subsectionOptions(Section $section): array
    {
        $options = [];

        foreach ($section->subsections() as $slug => $subsection) {
            $source = $subsection['source'];
            $sourceLabel = self::SOURCES[$source] ?? $source;
            $options[$slug] = [
                'label' => $subsection['label'],
                'source' => $source,
                'label_with_source' => "{$sourceLabel} · {$subsection['label']}",
            ];
        }

        return $options;
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedCategory(Section $section, Request $request, ?object $record = null): array
    {
        if ($record !== null) {
            $source = (string) $record->getRawOriginal('source');
            $subsection = (string) $record->getRawOriginal('subsection');
        } else {
            $source = (string) $request->input('source', '');
            $subsection = (string) $request->input('subsection', '');
        }

        $this->assertValidScope($section, $source, $subsection);

        $slugInput = trim((string) $request->input('slug'));
        $nameInput = (string) $request->input('name');
        $request->merge([
            'slug' => Str::slug($slugInput !== '' ? $slugInput : $nameInput),
        ]);

        $unique = Rule::unique($section->categoryModel(), 'slug')
            ->where(fn ($query) => $query->where('source', $source)->where('subsection', $subsection));

        if ($record !== null) {
            $unique->ignore($record->getKey());
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'name_en' => ['nullable', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:80', $unique],
        ]);

        return [
            'source' => $source,
            'subsection' => $subsection,
            'name' => $data['name'],
            'name_en' => $data['name_en'] ?? null,
            'slug' => $data['slug'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedSubcategory(Section $section, object $parent, Request $request, ?object $record = null): array
    {
        $slugInput = trim((string) $request->input('slug'));
        $nameInput = (string) $request->input('name');
        $request->merge([
            'slug' => Str::slug($slugInput !== '' ? $slugInput : $nameInput),
        ]);

        $unique = Rule::unique($section->subcategoryModel(), 'slug')
            ->where(fn ($query) => $query->where('category_id', $parent->getKey()));

        if ($record !== null) {
            $unique->ignore($record->getKey());
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'name_en' => ['nullable', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:80', $unique],
        ]);

        return [
            'name' => $data['name'],
            'name_en' => $data['name_en'] ?? null,
            'slug' => $data['slug'],
        ];
    }

    private function assertValidScope(Section $section, string $source, string $subsection): void
    {
        $sources = $this->sourcesFor($section);
        $subsectionConfig = $section->subsection($subsection);

        if (! array_key_exists($source, $sources)) {
            throw ValidationException::withMessages(['source' => 'La fuente seleccionada no es válida.']);
        }

        if ($subsectionConfig === null || $subsectionConfig['source'] !== $source) {
            throw ValidationException::withMessages(['subsection' => 'La subsección no corresponde a la fuente elegida.']);
        }
    }

    private function contentUsingCategory(Section $section, object $category): int
    {
        $slug = (string) $category->getRawOriginal('slug');

        return match ((string) $category->getRawOriginal('source')) {
            'projects' => $section->projectModel()::query()->where('kind', $slug)->count(),
            'posts' => $section->postModel()::query()->where('topic', $slug)->count(),
            'writings' => $section->allowsWritings()
                ? $section->writingModel()::query()->where('kind', $slug)->count()
                : 0,
            default => 0,
        };
    }

    private function contentUsingSubcategory(Section $section, object $subcategory): int
    {
        $id = $subcategory->getKey();

        return $section->projectModel()::query()->where('subcategory_id', $id)->count()
            + $section->postModel()::query()->where('subcategory_id', $id)->count()
            + ($section->allowsWritings()
                ? $section->writingModel()::query()->where('subcategory_id', $id)->count()
                : 0);
    }

    private function syncContentSlug(Section $section, string $source, string $oldSlug, string $newSlug): void
    {
        match ($source) {
            'projects' => $section->projectModel()::query()->where('kind', $oldSlug)->update(['kind' => $newSlug]),
            'posts' => $section->postModel()::query()->where('topic', $oldSlug)->update(['topic' => $newSlug]),
            'writings' => $section->allowsWritings()
                ? $section->writingModel()::query()->where('kind', $oldSlug)->update(['kind' => $newSlug])
                : 0,
            default => 0,
        };
    }
}
