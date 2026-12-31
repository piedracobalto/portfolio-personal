<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Section;
use App\Support\ContentSearch;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PostController extends AdminSectionController
{
    public function index(string $section, Request $request): View
    {
        $resolved = $this->section($section);
        $model = $resolved->postModel();
        $search = ContentSearch::normalize($request->query('q'));

        $query = $model::query()
            ->orderByRaw('published_at IS NULL')
            ->orderByDesc('published_at')
            ->orderBy('sort_order');

        ContentSearch::apply($query, $search, ['topic']);

        return view('admin.posts.index', [
            'section' => $resolved,
            'posts' => $query->get(),
            'search' => $search,
        ]);
    }

    public function create(string $section, Request $request): View
    {
        $resolved = $this->section($section);
        $model = $resolved->postModel();

        return view('admin.posts.form', [
            'section' => $resolved,
            'post' => new $model,
            'categories' => $this->categoriesFor($resolved, 'posts', 'blog'),
            'selectedCategory' => (string) $request->query('category', ''),
            'selectedSubcategory' => (string) $request->query('subcategory', ''),
        ]);
    }

    public function store(string $section, Request $request): RedirectResponse
    {
        $resolved = $this->section($section);
        $model = $resolved->postModel();
        $data = $this->validated($resolved, $request);

        $data['sort_order'] = (($maxOrder = $model::query()->max('sort_order')) === null ? 0 : (int) $maxOrder + 1);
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
            'categories' => $this->categoriesFor($resolved, 'posts', 'blog'),
            'selectedCategory' => (string) $record->topic,
            'selectedSubcategory' => (string) $record->subcategory_id,
        ]);
    }

    public function update(string $section, string $post, Request $request): RedirectResponse
    {
        $resolved = $this->section($section);
        $model = $resolved->postModel();
        $record = $model::query()->findOrFail($post);
        $data = $this->validated($resolved, $request, $record->getKey());

        $data['published_at'] = $request->boolean('published') ? ($record->published_at ?? now()) : null;
        unset($data['published'], $data['sort_order']);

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
        $slug = trim((string) $request->input('slug'));
        $request->merge([
            'slug' => $slug === '' ? Str::slug((string) $request->input('title')) : Str::slug($slug),
        ]);

        $allowedTopics = $this->allowedCategorySlugs($section, 'posts', 'blog');

        $data = $request->validate([
            'topic' => ['required', 'string', 'max:60', Rule::in($allowedTopics)],
            'title' => ['required', 'string', 'max:255'],
            'title_en' => ['nullable', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique($section->postModel(), 'slug')->ignore($ignoreId),
            ],
            'summary' => ['required', 'string', 'max:5000'],
            'summary_en' => ['nullable', 'string', 'max:5000'],
            'body' => ['required', 'string', 'max:200000'],
            'body_en' => ['nullable', 'string', 'max:200000'],
            'subcategory_id' => ['nullable', 'string', 'max:26'],
            'published' => ['nullable', 'boolean'],
        ]);

        $data['subcategory_id'] = $this->validateSubcategory(
            $section,
            'posts',
            (string) $data['topic'],
            'blog',
            $data['subcategory_id'] ?? null,
        );

        return $data;
    }
}
