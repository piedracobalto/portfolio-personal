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
            $model = ($activeSubsection['source'] ?? 'projects') === 'writings'
                ? $resolved->writingModel()
                : $resolved->projectModel();

            $items = $model::query()
                ->published()
                ->whereIn('kind', $activeSubsection['kinds'])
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
            $worksHeading = match ($resolved) {
                Section::Music => 'Repertorio',
                Section::Dev => 'Proyectos',
                Section::Politics => 'Investigaciones y proyectos',
            };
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
