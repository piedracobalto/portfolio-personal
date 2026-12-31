<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Section;
use App\Http\Controllers\Controller;
use App\Models\Core\ContactMessage;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = [];

        foreach (Section::cases() as $section) {
            $projects = $section->projectModel();
            $posts = $section->postModel();
            $blocks = $section->profileBlockModel();

            $stats[$section->value] = [
                'projects' => $projects::query()->count(),
                'published_projects' => $projects::query()->published()->count(),
                'posts' => $posts::query()->count(),
                'published_posts' => $posts::query()->published()->count(),
                'writings' => $section === Section::Politics ? $section->writingModel()::query()->count() : null,
                'published_writings' => $section === Section::Politics ? $section->writingModel()::query()->published()->count() : null,
                'blocks' => $blocks::query()->count(),
                'profile' => $section->profileModel()::current(),
            ];
        }

        return view('admin.dashboard', [
            'stats' => $stats,
            'unreadContacts' => ContactMessage::query()->whereNull('read_at')->count(),
        ]);
    }
}
