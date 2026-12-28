<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Section;
use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class WritingController extends Controller
{
    public function index(Request $request): View
    {
        $section = Section::Politics;
        $subsection = $this->subsection($request);
        $model = $section->writingModel();

        $query = $model::query()
            ->orderByRaw('published_at IS NULL')
            ->orderByDesc('published_at')
            ->orderBy('sort_order');

        if ($subsection !== null) {
            $query->whereIn('kind', $subsection['kinds']);
        }

        return view('admin.writings.index', [
            'section' => $section,
            'subsection' => $subsection,
            'writings' => $query->get(),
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
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $section = Section::Politics;
        $subsection = $this->subsection($request);
        $model = $section->writingModel();
        $data = $this->validated($request, $subsection);

        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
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
        ]);
    }

    public function update(string $writing, Request $request): RedirectResponse
    {
        $section = Section::Politics;
        $subsection = $this->subsection($request);
        $model = $section->writingModel();
        $record = $model::query()->findOrFail($writing);
        $data = $this->validated($request, $subsection, $record->getKey());

        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['published_at'] = $request->boolean('published') ? ($record->published_at ?? now()) : null;
        unset($data['published']);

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
    private function indexParameters(?array $subsection): array
    {
        return $subsection === null ? [] : ['subsection' => $subsection['slug']];
    }

    /**
     * @param  array{slug: string, label: string, source: string, kinds: list<string>}|null  $subsection
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?array $subsection = null, ?string $ignoreId = null): array
    {
        $request->merge([
            'slug' => trim((string) $request->input('slug')) ?: Str::slug((string) $request->input('title')),
        ]);

        $allowedKinds = $subsection['kinds'] ?? ['report', 'essay', 'article'];

        return $request->validate([
            'kind' => ['required', Rule::in($allowedKinds)],
            'title' => ['required', 'string', 'max:255'],
            'title_en' => ['nullable', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique(Section::Politics->writingModel(), 'slug')->ignore($ignoreId),
            ],
            'summary' => ['required', 'string'],
            'summary_en' => ['nullable', 'string'],
            'body' => ['required', 'string'],
            'body_en' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'published' => ['nullable', 'boolean'],
        ]);
    }
}
