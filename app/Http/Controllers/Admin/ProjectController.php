<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Section;
use App\Support\ContentSearch;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProjectController extends AdminSectionController
{
    public function index(string $section, Request $request): View
    {
        $resolved = $this->section($section);
        $subsection = $this->subsectionContext($resolved, $request, 'projects');
        $model = $resolved->projectModel();
        $search = ContentSearch::normalize($request->query('q'));

        $query = $model::query()
            ->orderByRaw('published_at IS NULL')
            ->orderByDesc('published_at')
            ->orderBy('sort_order');

        if ($subsection !== null) {
            $query->whereIn('kind', $this->allowedKindsForSubsection($resolved, $subsection));
        }

        ContentSearch::apply($query, $search, ['kind']);

        return view('admin.projects.index', [
            'section' => $resolved,
            'subsection' => $subsection,
            'projects' => $query->get(),
            'search' => $search,
        ]);
    }

    public function create(string $section, Request $request): View
    {
        $resolved = $this->section($section);
        $subsection = $this->subsectionContext($resolved, $request, 'projects');
        $model = $resolved->projectModel();

        return view('admin.projects.form', [
            'section' => $resolved,
            'subsection' => $subsection,
            'project' => new $model,
            'categories' => $this->categoriesFor($resolved, 'projects', $subsection['slug'] ?? null),
            'selectedCategory' => (string) $request->query('category', ''),
            'selectedSubcategory' => (string) $request->query('subcategory', ''),
        ]);
    }

    public function store(string $section, Request $request): RedirectResponse
    {
        $resolved = $this->section($section);
        $subsection = $this->subsectionContext($resolved, $request, 'projects');
        $model = $resolved->projectModel();
        $data = $this->validated($resolved, $request, $subsection);

        $data['sort_order'] = (($maxOrder = $model::query()->max('sort_order')) === null ? 0 : (int) $maxOrder + 1);
        $data['published_at'] = $request->boolean('published') ? now() : null;
        unset($data['published']);

        $model::query()->create($data);

        return redirect()->route('admin.projects.index', ['section' => $resolved->value] + $this->indexParameters($subsection))
            ->with('status', 'Obra creada.');
    }

    public function edit(string $section, string $project, Request $request): View
    {
        $resolved = $this->section($section);
        $subsection = $this->subsectionContext($resolved, $request, 'projects');
        $model = $resolved->projectModel();
        $record = $model::query()->findOrFail($project);

        return view('admin.projects.form', [
            'section' => $resolved,
            'subsection' => $subsection,
            'project' => $record,
            'categories' => $this->categoriesFor($resolved, 'projects', $subsection['slug'] ?? null),
            'selectedCategory' => (string) $record->kind,
            'selectedSubcategory' => (string) $record->subcategory_id,
        ]);
    }

    public function update(string $section, string $project, Request $request): RedirectResponse
    {
        $resolved = $this->section($section);
        $subsection = $this->subsectionContext($resolved, $request, 'projects');
        $model = $resolved->projectModel();
        $record = $model::query()->findOrFail($project);
        $data = $this->validated($resolved, $request, $subsection, $record->getKey());

        $data['published_at'] = $request->boolean('published') ? ($record->published_at ?? now()) : null;
        unset($data['published'], $data['sort_order']);

        $record->update($data);

        return redirect()->route('admin.projects.index', ['section' => $resolved->value] + $this->indexParameters($subsection))
            ->with('status', 'Obra actualizada.');
    }

    public function destroy(string $section, string $project, Request $request): RedirectResponse
    {
        $resolved = $this->section($section);
        $subsection = $this->subsectionContext($resolved, $request, 'projects');
        $model = $resolved->projectModel();
        $model::query()->findOrFail($project)->delete();

        return redirect()->route('admin.projects.index', ['section' => $resolved->value] + $this->indexParameters($subsection))
            ->with('status', 'Obra eliminada.');
    }

    public function toggle(string $section, string $project): RedirectResponse
    {
        $resolved = $this->section($section);
        $model = $resolved->projectModel();
        $record = $model::query()->findOrFail($project);

        $record->update([
            'published_at' => $record->published_at === null ? now() : null,
        ]);

        return back()->with('status', $record->published_at === null ? 'Obra despublicada.' : 'Obra publicada.');
    }

    /**
     * @param  array{slug: string, label: string, source: string, kinds: list<string>}|null  $subsection
     * @return list<string>
     */
    private function allowedKindsForSubsection(Section $section, array $subsection): array
    {
        return $this->allowedCategorySlugs($section, 'projects', $subsection['slug']);
    }

    /**
     * @param  array{slug: string, label: string, source: string, kinds: list<string>}|null  $subsection
     * @return array<string, mixed>
     */
    private function validated(Section $section, Request $request, ?array $subsection = null, ?string $ignoreId = null): array
    {
        $slug = trim((string) $request->input('slug'));
        $request->merge([
            'slug' => $slug === '' ? Str::slug((string) $request->input('title')) : Str::slug($slug),
        ]);

        $allowedKinds = $this->allowedCategorySlugs($section, 'projects', $subsection['slug'] ?? null);

        $data = $request->validate([
            'kind' => ['required', Rule::in($allowedKinds)],
            'title' => ['required', 'string', 'max:255'],
            'title_en' => ['nullable', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique($section->projectModel(), 'slug')->ignore($ignoreId),
            ],
            'summary' => ['required', 'string', 'max:5000'],
            'summary_en' => ['nullable', 'string', 'max:5000'],
            'body' => ['required', 'string', 'max:200000'],
            'body_en' => ['nullable', 'string', 'max:200000'],
            'year' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'role' => ['nullable', 'string', 'max:255'],
            'role_en' => ['nullable', 'string', 'max:255'],
            'subcategory_id' => ['nullable', 'string', 'max:26'],
            'published' => ['nullable', 'boolean'],
        ]);

        $data['subcategory_id'] = $this->validateSubcategory(
            $section,
            'projects',
            (string) $data['kind'],
            $subsection['slug'] ?? null,
            $data['subcategory_id'] ?? null,
        );

        return $data;
    }
}
