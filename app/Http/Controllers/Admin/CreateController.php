<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Section;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CreateController extends AdminSectionController
{
    public function index(Request $request): View
    {
        $section = null;
        $subsection = null;
        $categories = collect();

        $sectionParam = (string) $request->query('section', '');
        $subsectionParam = (string) $request->query('subsection', '');

        if ($sectionParam !== '') {
            $section = Section::tryFrom($sectionParam);
            abort_if($section === null, 404);
        }

        if ($section !== null && $subsectionParam !== '') {
            $configured = $section->subsections()[$subsectionParam] ?? null;
            abort_if($configured === null, 404);

            $subsection = ['slug' => $subsectionParam] + $configured;
            $categories = $this->categoriesFor($section, $configured['source'], $subsectionParam);
        }

        $subsectionOptions = [];

        foreach (Section::cases() as $case) {
            foreach ($case->subsections() as $slug => $item) {
                $subsectionOptions[] = [
                    'section' => $case->value,
                    'slug' => $slug,
                    'label' => $case->shortLabel().' · '.$item['label'],
                    'source' => $item['source'],
                ];
            }
        }

        return view('admin.create.index', [
            'section' => $section,
            'subsection' => $subsection,
            'categories' => $categories,
            'subsectionOptions' => $subsectionOptions,
        ]);
    }

    public function go(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'section' => ['required', Rule::enum(Section::class)],
            'subsection' => ['required', 'string', 'max:60'],
            'category' => ['required', 'string', 'max:80'],
            'subcategory' => ['nullable', 'string', 'max:26'],
        ]);

        $section = Section::from($data['section']);
        $subsection = $section->subsection($data['subsection']);
        abort_if($subsection === null, 404);

        $category = $section->categoryModel()::query()
            ->where('source', $subsection['source'])
            ->where('subsection', $data['subsection'])
            ->where('slug', $data['category'])
            ->firstOrFail();

        $subcategoryId = null;

        if (filled($data['subcategory'] ?? null)) {
            $subcategoryId = $section->subcategoryModel()::query()
                ->whereKey($data['subcategory'])
                ->where('category_id', $category->getKey())
                ->value('id');

            if ($subcategoryId === null) {
                return back()->withInput()->withErrors([
                    'subcategory' => 'La subcategoría no pertenece a la categoría elegida.',
                ]);
            }
        }

        $parameters = [
            'category' => $category->getRawOriginal('slug'),
        ];

        if ($subcategoryId !== null) {
            $parameters['subcategory'] = $subcategoryId;
        }

        if ($subsection['source'] === 'posts') {
            return redirect()->route('admin.posts.create', ['section' => $section->value] + $parameters);
        }

        if ($subsection['source'] === 'writings') {
            return redirect()->route('admin.writings.create', ['subsection' => $data['subsection']] + $parameters);
        }

        return redirect()->route('admin.projects.create', [
            'section' => $section->value,
            'subsection' => $data['subsection'],
        ] + $parameters);
    }
}
