<?php

namespace App\Http\Controllers;

use App\Enums\Section;
use App\Models\Core\Setting;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $profiles = [];
        $featuredBySection = [];

        foreach (Section::cases() as $section) {
            $profileModel = $section->profileModel();
            $profiles[$section->value] = $profileModel::current();

            $featuredBySection[$section->value] = $section->projectModel()::query()
                ->published()
                ->featured()
                ->ordered()
                ->limit(2)
                ->get();
        }

        // Intercalar destacados por vertical (máx. 6) sin JOINs entre bases.
        $featured = [];
        for ($position = 0; $position < 2; $position++) {
            foreach (Section::cases() as $section) {
                $project = $featuredBySection[$section->value][$position] ?? null;

                if ($project !== null) {
                    $featured[] = ['section' => $section, 'project' => $project];
                }
            }
        }

        return view('home', [
            'profiles' => $profiles,
            'featured' => $featured,
            'settings' => Setting::asArray(),
        ]);
    }
}
