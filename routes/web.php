<?php

use App\Http\Controllers\BlogPostController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SectionController;
use Illuminate\Support\Facades\Route;

Route::get('/descarga/{ulid}', DownloadController::class)->name('downloads.show');

$sectionSlugs = array_column(config('sections'), 'slug');
$subsectionSlugs = collect(config('sections'))
    ->flatMap(fn (array $section): array => array_keys($section['subsections'] ?? []))
    ->unique()
    ->values()
    ->all();

$registerRoutes = function (string $namePrefix = '', string $prefix = '') use ($sectionSlugs, $subsectionSlugs): void {
    Route::prefix($prefix)->group(function () use ($namePrefix, $sectionSlugs, $subsectionSlugs): void {
        Route::get('/', HomeController::class)->name($namePrefix.'home');

        Route::get('/{section}/buscar', SearchController::class)
            ->whereIn('section', $sectionSlugs)
            ->name($namePrefix.'search');

        Route::get('/{section}/blog/{slug}', BlogPostController::class)
            ->whereIn('section', $sectionSlugs)
            ->name($namePrefix.'blog.show');

        Route::get('/{section}/{subsection}', SectionController::class)
            ->whereIn('section', $sectionSlugs)
            ->whereIn('subsection', $subsectionSlugs)
            ->name($namePrefix.'sections.subsection');

        Route::get('/{section}', SectionController::class)
            ->whereIn('section', $sectionSlugs)
            ->name($namePrefix.'sections.show');
    });
};

$registerRoutes();
$registerRoutes('en.', 'en');

require __DIR__.'/web/admin.php';
