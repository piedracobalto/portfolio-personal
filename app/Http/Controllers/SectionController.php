<?php

namespace App\Http\Controllers;

use App\Enums\Section;
use App\Models\Core\Setting;
use Illuminate\Contracts\View\View;

class SectionController extends Controller
{
    public function __invoke(string $section): View
    {
        $resolved = Section::fromSlug($section);
        abort_if($resolved === null, 404);

        $profileModel = $resolved->profileModel();

        return view('sections.show', [
            'section' => $resolved,
            'profile' => $profileModel::current(),
            'projects' => $resolved->projectModel()::query()
                ->published()
                ->ordered()
                ->get(),
            'settings' => Setting::asArray(),
        ]);
    }
}
