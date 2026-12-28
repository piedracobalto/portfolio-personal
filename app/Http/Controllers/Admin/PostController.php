<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Section;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PostController extends AdminSectionController
{
    public function index(string $section): View
    {
        $resolved = $this->section($section);
        $model = $resolved->postModel();

        $posts = $model::query()
            ->orderByRaw('published_at IS NULL')
            ->orderByDesc('published_at')
            ->orderBy('sort_order')
            ->get();

        return view('admin.posts.index', [
            'section' => $resolved,
            'posts' => $posts,
        ]);
    }

    public function create(string $section): View
    {
        $resolved = $this->section($section);
        $model = $resolved->postModel();

        return view('admin.posts.form', [
            'section' => $resolved,
            'post' => new $model,
            'topics' => $resolved->topics(),
        ]);
    }

    public function store(string $section, Request $request): RedirectResponse
    {
        $resolved = $this->section($section);
        $model = $resolved->postModel();
        $data = $this->validated($resolved, $request);

        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['published_at'] = $request->boolean('published') ? now() : null;
        unset($data['published']);

        $model::query()->create($data);

        return redirect()->route('admin.posts.index', $resolved->value)
            ->with('status', 'Entrada creada.');
    }

    public function edit(string $section, string $post): View
    {
        $resolved = $this->section($section);
        $model = $resolved->postModel();
        $record = $model::query()->findOrFail($post);

        return view('admin.posts.form', [
            'section' => $resolved,
            'post' => $record,
            'topics' => $resolved->topics(),
        ]);
    }

    public function update(string $section, string $post, Request $request): RedirectResponse
    {
        $resolved = $this->section($section);
        $model = $resolved->postModel();
        $record = $model::query()->findOrFail($post);
        $data = $this->validated($resolved, $request, $record->getKey());

        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['published_at'] = $request->boolean('published') ? ($record->published_at ?? now()) : null;
        unset($data['published']);

        $record->update($data);

        return redirect()->route('admin.posts.index', $resolved->value)
            ->with('status', 'Entrada actualizada.');
    }

    public function destroy(string $section, string $post): RedirectResponse
    {
        $resolved = $this->section($section);
        $model = $resolved->postModel();
        $model::query()->findOrFail($post)->delete();

        return redirect()->route('admin.posts.index', $resolved->value)
            ->with('status', 'Entrada eliminada.');
    }

    public function toggle(string $section, string $post): RedirectResponse
    {
        $resolved = $this->section($section);
        $model = $resolved->postModel();
        $record = $model::query()->findOrFail($post);

        $record->update([
            'published_at' => $record->published_at === null ? now() : null,
        ]);

        return back()->with('status', $record->published_at === null ? 'Entrada despublicada.' : 'Entrada publicada.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Section $section, Request $request, ?string $ignoreId = null): array
    {
        $request->merge([
            'slug' => trim((string) $request->input('slug')) ?: Str::slug((string) $request->input('title')),
        ]);

        return $request->validate([
            'topic' => ['required', 'string', 'max:60'],
            'title' => ['required', 'string', 'max:255'],
            'title_en' => ['nullable', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique($section->postModel(), 'slug')->ignore($ignoreId),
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
