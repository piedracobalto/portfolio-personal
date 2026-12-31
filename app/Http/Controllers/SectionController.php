<?php

namespace App\Http\Controllers;

use App\Enums\Section;
use App\Models\Core\Setting;
use Illuminate\Contracts\View\View;

class SectionController extends Controller
{
    public function __invoke(string $section, ?string $subsection = null): View
    {
        $resolved = Section::fromSlug($section);
        abort_if($resolved === null, 404);

        $activeSubsection = null;

        if ($subsection !== null) {
            $activeSubsection = $resolved->subsection($subsection);
            abort_if($activeSubsection === null, 404);
        }

        $profileModel = $resolved->profileModel();
        $profile = $profileModel::current();

        if ($activeSubsection !== null) {
            if (($activeSubsection['source'] ?? 'projects') === 'posts') {
                $postModel = $resolved->postModel();
                $topics = $postModel::query()
                    ->published()
                    ->distinct()
                    ->orderBy('topic')
                    ->pluck('topic')
                    ->all();

                $activeTopic = (string) request()->query('topic', '');
                $activeTopic = in_array($activeTopic, $topics, true) ? $activeTopic : null;

                $items = $postModel::query()
                    ->published()
                    ->when($activeTopic, fn ($query, string $topic) => $query->where('topic', $topic))
                    ->ordered()
                    ->get();

                return view('sections.blog.index', [
                    'section' => $resolved,
                    'profile' => $profile,
                    'items' => $items,
                    'topics' => $topics,
                    'activeTopic' => $activeTopic,
                    'activeSubsection' => $activeSubsection,
                    'activeSubsectionSlug' => $subsection,
                    'pageTitle' => $activeSubsection['label'].' — '.$resolved->label(),
                    'settings' => Setting::asArray(),
                ]);
            }

            $model = ($activeSubsection['source'] ?? 'projects') === 'writings'
                ? $resolved->writingModel()
                : $resolved->projectModel();

            $configuredKinds = $activeSubsection['kinds'] ?? [];
            $categoryKinds = $resolved->categoryModel()::query()
                ->where('source', $activeSubsection['source'] ?? 'projects')
                ->where('subsection', $subsection)
                ->pluck('slug')
                ->all();
            $allowedKinds = array_values(array_unique(array_merge($configuredKinds, $categoryKinds)));

            $items = $model::query()
                ->published()
                ->whereIn('kind', $allowedKinds)
                ->ordered()
                ->get();

            $pageTitle = $activeSubsection['label'].' — '.$resolved->label();
            $worksHeading = $activeSubsection['label'];
        } else {
            $items = $resolved->projectModel()::query()
                ->published()
                ->ordered()
                ->get();

            $pageTitle = $resolved->label();
            $worksHeading = $resolved->worksHeading();
        }

        return view('sections.show', [
            'section' => $resolved,
            'profile' => $profile,
            'items' => $items,
            'activeSubsection' => $activeSubsection,
            'activeSubsectionSlug' => $subsection,
            'pageTitle' => $pageTitle,
            'worksHeading' => $worksHeading,
            'settings' => Setting::asArray(),
        ]);
    }
}
