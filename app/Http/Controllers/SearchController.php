<?php

namespace App\Http\Controllers;

use App\Enums\Section;
use App\Models\Core\Setting;
use App\Support\ContentSearch;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function __invoke(string $section, Request $request): View
    {
        $resolved = Section::fromSlug($section);
        abort_if($resolved === null, 404);

        $search = ContentSearch::normalize($request->query('q'));
        $results = [
            'posts' => collect(),
            'projects' => collect(),
            'writings' => collect(),
        ];

        if ($search !== '') {
            $postsQuery = $resolved->postModel()::query()->published();
            ContentSearch::apply($postsQuery, $search, ['topic']);
            $results['posts'] = $postsQuery->ordered()->limit(50)->get();

            $projectsQuery = $resolved->projectModel()::query()->published();
            ContentSearch::apply($projectsQuery, $search, ['kind']);
            $results['projects'] = $projectsQuery->ordered()->limit(50)->get();

            if ($resolved->allowsWritings()) {
                $writingsQuery = $resolved->writingModel()::query()->published();
                ContentSearch::apply($writingsQuery, $search, ['kind']);
                $results['writings'] = $writingsQuery->ordered()->limit(50)->get();
            }
        }

        return view('search.index', [
            'section' => $resolved,
            'search' => $search,
            'results' => $results,
            'settings' => Setting::asArray(),
        ]);
    }
}
