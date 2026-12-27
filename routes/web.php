<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\SectionController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/{section}', SectionController::class)
    ->whereIn('section', array_column(config('sections'), 'slug'))
    ->name('sections.show');
