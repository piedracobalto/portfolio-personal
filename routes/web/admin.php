<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FooterController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\WritingController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [AuthController::class, 'create'])->name('login');
        Route::post('login', [AuthController::class, 'store'])->name('login.store');
    });

    Route::middleware(['auth', 'can:admin'])->group(function () {
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::post('logout', [AuthController::class, 'destroy'])->name('logout');

        // Blog (posts) por sección
        Route::get('{section}/posts', [PostController::class, 'index'])->name('posts.index');
        Route::get('{section}/posts/create', [PostController::class, 'create'])->name('posts.create');
        Route::post('{section}/posts', [PostController::class, 'store'])->name('posts.store');
        Route::get('{section}/posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
        Route::put('{section}/posts/{post}', [PostController::class, 'update'])->name('posts.update');
        Route::delete('{section}/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');
        Route::post('{section}/posts/{post}/toggle', [PostController::class, 'toggle'])->name('posts.toggle');

        // Obras / proyectos por sección
        Route::get('{section}/projects', [ProjectController::class, 'index'])->name('projects.index');
        Route::get('{section}/projects/create', [ProjectController::class, 'create'])->name('projects.create');
        Route::post('{section}/projects', [ProjectController::class, 'store'])->name('projects.store');
        Route::get('{section}/projects/{project}/edit', [ProjectController::class, 'edit'])->name('projects.edit');
        Route::put('{section}/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
        Route::delete('{section}/projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');
        Route::post('{section}/projects/{project}/toggle', [ProjectController::class, 'toggle'])->name('projects.toggle');

        // Publicaciones (writings) solo en Ciencia Política
        Route::get('politics/writings', [WritingController::class, 'index'])->name('writings.index');
        Route::get('politics/writings/create', [WritingController::class, 'create'])->name('writings.create');
        Route::post('politics/writings', [WritingController::class, 'store'])->name('writings.store');
        Route::get('politics/writings/{writing}/edit', [WritingController::class, 'edit'])->name('writings.edit');
        Route::put('politics/writings/{writing}', [WritingController::class, 'update'])->name('writings.update');
        Route::delete('politics/writings/{writing}', [WritingController::class, 'destroy'])->name('writings.destroy');
        Route::post('politics/writings/{writing}/toggle', [WritingController::class, 'toggle'])->name('writings.toggle');

        // Footer y contacto por sección
        Route::get('{section}/footer', [FooterController::class, 'edit'])->name('footer.edit');
        Route::put('{section}/footer', [FooterController::class, 'update'])->name('footer.update');

        // Editor del "Sobre mí" por sección
        Route::get('{section}/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('{section}/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::post('{section}/profile/blocks', [ProfileController::class, 'storeBlock'])->name('profile.blocks.store');
        Route::put('{section}/profile/blocks/{block}', [ProfileController::class, 'updateBlock'])->name('profile.blocks.update');
        Route::delete('{section}/profile/blocks/{block}', [ProfileController::class, 'destroyBlock'])->name('profile.blocks.destroy');
        Route::post('{section}/profile/blocks/{block}/move', [ProfileController::class, 'moveBlock'])->name('profile.blocks.move');
    });
});
