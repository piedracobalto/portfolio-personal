<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Section;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

abstract class AdminSectionController extends Controller
{
    protected function section(string $section): Section
    {
        $resolved = Section::tryFrom($section);
        abort_if($resolved === null, 404);

        return $resolved;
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
