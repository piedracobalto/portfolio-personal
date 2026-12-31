<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Section;
use App\Support\ContentSearch;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class SearchController extends AdminSectionController
{
    public function index(Request $request): View
    {
        $search = ContentSearch::normalize($request->query('q'));
        $sectionParam = (string) $request->query('section', '');
        $section = null;
        $results = [
            'posts' => collect(),
            'projects' => collect(),
            'writings' => collect(),
        ];

        if ($sectionParam !== '') {
            $section = Section::tryFrom($sectionParam);
            abort_if($section === null, 404);

            if ($search !== '') {
                $postsQuery = $section->postModel()::query();
                ContentSearch::apply($postsQuery, $search, ['topic']);
                $results['posts'] = $postsQuery->orderByDesc('created_at')->limit(50)->get();

                $projectsQuery = $section->projectModel()::query();
                ContentSearch::apply($projectsQuery, $search, ['kind']);
                $results['projects'] = $projectsQuery->orderByDesc('created_at')->limit(50)->get();

                if ($section->allowsWritings()) {
                    $writingsQuery = $section->writingModel()::query();
                    ContentSearch::apply($writingsQuery, $search, ['kind']);
                    $results['writings'] = $writingsQuery->orderByDesc('created_at')->limit(50)->get();
                }
            }
        }

        return view('admin.search.index', [
            'section' => $section,
            'search' => $search,
            'results' => $results,
        ]);
    }
}
