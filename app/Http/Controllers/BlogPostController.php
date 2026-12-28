<?php

namespace App\Http\Controllers;

use App\Enums\Section;
use App\Models\Core\Setting;
use Illuminate\Contracts\View\View;

class BlogPostController extends Controller
{
    public function __invoke(string $section, string $slug): View
    {
        $resolved = Section::fromSlug($section);
        abort_if($resolved === null, 404);

        $post = $resolved->postModel()::query()
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        $profile = $resolved->profileModel()::current();
        $related = $resolved->postModel()::query()
            ->published()
            ->whereKeyNot($post->getKey())
            ->ordered()
            ->limit(3)
            ->get();

        return view('sections.blog.show', [
            'section' => $resolved,
            'post' => $post,
            'profile' => $profile,
            'related' => $related,
            'pageTitle' => $post->title.' — '.$resolved->label(),
            'settings' => Setting::asArray(),
        ]);
    }
}
