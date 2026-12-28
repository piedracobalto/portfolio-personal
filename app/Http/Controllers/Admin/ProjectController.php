<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Section;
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

        $query = $model::query()
            ->orderByRaw('published_at IS NULL')
            ->orderByDesc('published_at')
            ->orderBy('sort_order');

        if ($subsection !== null) {
            $query->whereIn('kind', $subsection['kinds']);
        }

        return view('admin.projects.index', [
            'section' => $resolved,
            'subsection' => $subsection,
            'projects' => $query->get(),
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
        ]);
    }

    public function store(string $section, Request $request): RedirectResponse
    {
        $resolved = $this->section($section);
        $subsection = $this->subsectionContext($resolved, $request, 'projects');
        $model = $resolved->projectModel();
        $data = $this->validated($resolved, $request, $subsection);

        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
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
        ]);
    }

    public function update(string $section, string $project, Request $request): RedirectResponse
    {
        $resolved = $this->section($section);
        $subsection = $this->subsectionContext($resolved, $request, 'projects');
        $model = $resolved->projectModel();
        $record = $model::query()->findOrFail($project);
        $data = $this->validated($resolved, $request, $subsection, $record->getKey());

        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['published_at'] = $request->boolean('published') ? ($record->published_at ?? now()) : null;
        unset($data['published']);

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
     * @return array<string, mixed>
     */
    private function validated(Section $section, Request $request, ?array $subsection = null, ?string $ignoreId = null): array
    {
        $request->merge([
            'slug' => trim((string) $request->input('slug')) ?: Str::slug((string) $request->input('title')),
        ]);

        $allowedKinds = $subsection['kinds'] ?? array_keys($section->kinds());

        return $request->validate([
            'kind' => ['required', Rule::in($allowedKinds)],
            'title' => ['required', 'string', 'max:255'],
            'title_en' => ['nullable', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique($section->projectModel(), 'slug')->ignore($ignoreId),
            ],
            'summary' => ['required', 'string'],
            'summary_en' => ['nullable', 'string'],
            'body' => ['required', 'string'],
            'body_en' => ['nullable', 'string'],
            'year' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'role' => ['nullable', 'string', 'max:255'],
            'role_en' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'published' => ['nullable', 'boolean'],
        ]);
    }
}
