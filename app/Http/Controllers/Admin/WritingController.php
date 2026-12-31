<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Section;
use App\Support\ContentSearch;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class WritingController extends AdminSectionController
{
    public function index(Request $request): View
    {
        $section = Section::Politics;
        $subsection = $this->subsection($request);
        $model = $section->writingModel();
        $search = ContentSearch::normalize($request->query('q'));

        $query = $model::query()
            ->orderByRaw('published_at IS NULL')
            ->orderByDesc('published_at')
            ->orderBy('sort_order');

        if ($subsection !== null) {
            $query->whereIn('kind', $this->allowedCategorySlugs($section, 'writings', $subsection['slug']));
        }

        ContentSearch::apply($query, $search, ['kind']);

        return view('admin.writings.index', [
            'section' => $section,
            'subsection' => $subsection,
            'writings' => $query->get(),
            'search' => $search,
        ]);
    }

    public function create(Request $request): View
    {
        $section = Section::Politics;
        $subsection = $this->subsection($request);
        $model = $section->writingModel();

        return view('admin.writings.form', [
            'section' => $section,
            'subsection' => $subsection,
            'writing' => new $model,
            'categories' => $this->categoriesFor($section, 'writings', $subsection['slug'] ?? null),
            'selectedCategory' => (string) $request->query('category', ''),
            'selectedSubcategory' => (string) $request->query('subcategory', ''),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $section = Section::Politics;
        $subsection = $this->subsection($request);
        $model = $section->writingModel();
        $data = $this->validated($request, $subsection);

        $data['sort_order'] = (($maxOrder = $model::query()->max('sort_order')) === null ? 0 : (int) $maxOrder + 1);
        $data['published_at'] = $request->boolean('published') ? now() : null;
        unset($data['published']);

        $model::query()->create($data);

        return redirect()->route('admin.writings.index', $this->indexParameters($subsection))
            ->with('status', 'Publicación creada.');
    }

    public function edit(string $writing, Request $request): View
    {
        $section = Section::Politics;
        $subsection = $this->subsection($request);
        $model = $section->writingModel();
        $record = $model::query()->findOrFail($writing);

        return view('admin.writings.form', [
            'section' => $section,
            'subsection' => $subsection,
            'writing' => $record,
            'categories' => $this->categoriesFor($section, 'writings', $subsection['slug'] ?? null),
            'selectedCategory' => (string) $record->kind,
            'selectedSubcategory' => (string) $record->subcategory_id,
        ]);
    }

    public function update(string $writing, Request $request): RedirectResponse
    {
        $section = Section::Politics;
        $subsection = $this->subsection($request);
        $model = $section->writingModel();
        $record = $model::query()->findOrFail($writing);
        $data = $this->validated($request, $subsection, $record->getKey());

        $data['published_at'] = $request->boolean('published') ? ($record->published_at ?? now()) : null;
        unset($data['published'], $data['sort_order']);

        $record->update($data);

        return redirect()->route('admin.writings.index', $this->indexParameters($subsection))
            ->with('status', 'Publicación actualizada.');
    }

    public function destroy(string $writing, Request $request): RedirectResponse
    {
        $section = Section::Politics;
        $subsection = $this->subsection($request);
        $model = $section->writingModel();
        $model::query()->findOrFail($writing)->delete();

        return redirect()->route('admin.writings.index', $this->indexParameters($subsection))
            ->with('status', 'Publicación eliminada.');
    }

    public function toggle(string $writing): RedirectResponse
    {
        $section = Section::Politics;
        $model = $section->writingModel();
        $record = $model::query()->findOrFail($writing);

        $record->update([
            'published_at' => $record->published_at === null ? now() : null,
        ]);

        return back()->with('status', $record->published_at === null ? 'Publicación despublicada.' : 'Publicación publicada.');
    }

    /**
     * @return array{slug: string, label: string, source: string, kinds: list<string>}|null
     */
    private function subsection(Request $request): ?array
    {
        $slug = (string) $request->query('subsection', '');
        if ($slug === '') {
            return null;
        }

        $subsection = Section::Politics->subsection($slug);
        abort_if($subsection === null || ($subsection['source'] ?? 'projects') !== 'writings', 404);

        return ['slug' => $slug] + $subsection;
    }

    /**
     * @param  array{slug: string, label: string, source: string, kinds: list<string>}|null  $subsection
     * @return array<string, string>
     */
    protected function indexParameters(?array $subsection): array
    {
        return $subsection === null ? [] : ['subsection' => $subsection['slug']];
    }

    /**
     * @param  array{slug: string, label: string, source: string, kinds: list<string>}|null  $subsection
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?array $subsection = null, ?string $ignoreId = null): array
    {
        $slug = trim((string) $request->input('slug'));
        $request->merge([
            'slug' => $slug === '' ? Str::slug((string) $request->input('title')) : Str::slug($slug),
        ]);

        $allowedKinds = $this->allowedCategorySlugs(Section::Politics, 'writings', $subsection['slug'] ?? null);

        $data = $request->validate([
            'kind' => ['required', Rule::in($allowedKinds)],
            'title' => ['required', 'string', 'max:255'],
            'title_en' => ['nullable', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique(Section::Politics->writingModel(), 'slug')->ignore($ignoreId),
            ],
            'summary' => ['required', 'string', 'max:5000'],
            'summary_en' => ['nullable', 'string', 'max:5000'],
            'body' => ['required', 'string', 'max:200000'],
            'body_en' => ['nullable', 'string', 'max:200000'],
            'subcategory_id' => ['nullable', 'string', 'max:26'],
            'published' => ['nullable', 'boolean'],
        ]);

        $data['subcategory_id'] = $this->validateSubcategory(
            Section::Politics,
            'writings',
            (string) $data['kind'],
            $subsection['slug'] ?? null,
            $data['subcategory_id'] ?? null,
        );

        return $data;
    }
}
