<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\SectionController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

$sectionSlugs = array_column(config('sections'), 'slug');
$subsectionSlugs = collect(config('sections'))
    ->flatMap(fn (array $section): array => array_keys($section['subsections'] ?? []))
    ->unique()
    ->values()
    ->all();

Route::get('/{section}/{subsection}', SectionController::class)
    ->whereIn('section', $sectionSlugs)
    ->whereIn('subsection', $subsectionSlugs)
    ->name('sections.subsection');

Route::get('/{section}', SectionController::class)
    ->whereIn('section', $sectionSlugs)
    ->name('sections.show');
