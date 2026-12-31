<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\CreateController;
use App\Http\Controllers\Admin\DownloadController;
use App\Http\Controllers\Admin\FooterController;
use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\SearchController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\WritingController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->middleware('admin.sanitize')->group(function () {
    // /admin muestra el login si no hay sesión y el dashboard si ya iniciaste sesión.
    Route::get('/', HomeController::class)->name('dashboard');
    Route::get('login', fn () => redirect()->route('admin.dashboard'))->name('login');
    Route::post('login', [AuthController::class, 'store'])->name('login.store');

    Route::middleware(['auth', 'can:admin'])->group(function () {
        Route::post('logout', [AuthController::class, 'destroy'])->name('logout');

        // Crear contenido con asistente sección → subsección → categoría → subcategoría.
        Route::get('create', [CreateController::class, 'index'])->name('create.index');
        Route::get('create/go', [CreateController::class, 'go'])->name('create.go');

        // Buscador del backoffice (siempre acotado a una sección/conexión).
        Route::get('search', [SearchController::class, 'index'])->name('search.index');

        // Ajustes globales (core) y bandeja de contacto (core)
        Route::get('settings', [SettingsController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [SettingsController::class, 'update'])->name('settings.update');
        Route::get('contacts', [ContactController::class, 'index'])->name('contacts.index');
        Route::post('contacts/{message}/toggle', [ContactController::class, 'toggle'])->whereNumber('message')->name('contacts.toggle');
        Route::delete('contacts/{message}', [ContactController::class, 'destroy'])->whereNumber('message')->name('contacts.destroy');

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

        // Categorías y subcategorías por sección (orden automático)
        Route::get('{section}/categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::post('{section}/categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::put('{section}/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('{section}/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
        Route::post('{section}/categories/{category}/subcategories', [CategoryController::class, 'storeSubcategory'])->name('subcategories.store');
        Route::put('{section}/categories/{category}/subcategories/{subcategory}', [CategoryController::class, 'updateSubcategory'])->name('subcategories.update');
        Route::delete('{section}/categories/{category}/subcategories/{subcategory}', [CategoryController::class, 'destroySubcategory'])->name('subcategories.destroy');
        Route::post('{section}/footer/social-links', [FooterController::class, 'storeSocialLink'])->name('footer.social-links.store');
        Route::put('{section}/footer/social-links/{socialLink}', [FooterController::class, 'updateSocialLink'])->name('footer.social-links.update');
        Route::delete('{section}/footer/social-links/{socialLink}', [FooterController::class, 'destroySocialLink'])->name('footer.social-links.destroy');

        // Descargables (archivo privado) y media (imágenes públicas) por sección
        Route::get('{section}/downloads', [DownloadController::class, 'index'])->name('downloads.index');
        Route::get('{section}/downloads/create', [DownloadController::class, 'create'])->name('downloads.create');
        Route::post('{section}/downloads', [DownloadController::class, 'store'])->name('downloads.store');
        Route::get('{section}/downloads/{downloadable}/edit', [DownloadController::class, 'edit'])->name('downloads.edit');
        Route::put('{section}/downloads/{downloadable}', [DownloadController::class, 'update'])->name('downloads.update');
        Route::delete('{section}/downloads/{downloadable}', [DownloadController::class, 'destroy'])->name('downloads.destroy');
        Route::post('{section}/downloads/{downloadable}/toggle', [DownloadController::class, 'toggle'])->name('downloads.toggle');

        Route::get('{section}/media', [MediaController::class, 'index'])->name('media.index');
        Route::post('{section}/media', [MediaController::class, 'store'])->name('media.store');
        Route::delete('{section}/media/{media}', [MediaController::class, 'destroy'])->name('media.destroy');

        // Editor del "Sobre mí" por sección
        Route::get('{section}/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('{section}/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::post('{section}/profile/blocks', [ProfileController::class, 'storeBlock'])->name('profile.blocks.store');
        Route::put('{section}/profile/blocks/{block}', [ProfileController::class, 'updateBlock'])->name('profile.blocks.update');
        Route::delete('{section}/profile/blocks/{block}', [ProfileController::class, 'destroyBlock'])->name('profile.blocks.destroy');
        Route::post('{section}/profile/blocks/{block}/move', [ProfileController::class, 'moveBlock'])->name('profile.blocks.move');
    });
});
