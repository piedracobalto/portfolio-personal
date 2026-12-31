<?php

use App\Models\Dev\Post as DevPost;
use App\Models\Music\Category as MusicCategory;
use App\Models\Music\Project as MusicProject;
use App\Models\User;

beforeEach(function () {
    $this->seed();
});

function taxonomyAdmin(): User
{
    return User::query()->where('username', 'administrador-pedro-cuomo-ghio')->firstOrFail();
}

it('creates, updates and deletes categories and subcategories with automatic order and isolation', function () {
    $this->actingAs(taxonomyAdmin());

    $this->get('/admin/music/categories')->assertOk()
        ->assertSee('Categorías y subcategorías')
        ->assertSee('Canciones')
        ->assertSee('Blog');

    $this->post('/admin/music/categories', [
        'source' => 'projects',
        'subsection' => 'canciones',
        'name' => 'Baladas',
        'name_en' => 'Ballads',
        'slug' => '',
    ])->assertRedirect(route('admin.categories.index', 'music'))->assertSessionHasNoErrors();

    $category = MusicCategory::query()->where('slug', 'baladas')->firstOrFail();

    expect($category->name_en)->toBe('Ballads')
        ->and($category->sort_order)->toBe(1)
        ->and($category->getRawOriginal('source'))->toBe('projects');

    $this->post("/admin/music/categories/{$category->getKey()}/subcategories", [
        'name' => 'Balada lenta',
        'name_en' => 'Slow ballad',
        'slug' => '',
    ])->assertRedirect(route('admin.categories.index', 'music'))->assertSessionHasNoErrors();

    $subcategory = $category->subcategories()->where('slug', 'balada-lenta')->firstOrFail();
    expect($subcategory->sort_order)->toBe(0);

    $this->put("/admin/music/categories/{$category->getKey()}", [
        'source' => 'projects',
        'subsection' => 'canciones',
        'name' => 'Baladas nuevas',
        'name_en' => 'New ballads',
        'slug' => 'baladas',
    ])->assertRedirect(route('admin.categories.index', 'music'))->assertSessionHasNoErrors();

    expect($category->fresh()->name)->toBe('Baladas nuevas');

    $this->put("/admin/music/categories/{$category->getKey()}/subcategories/{$subcategory->getKey()}", [
        'name' => 'Balada lenta editada',
        'name_en' => 'Edited slow ballad',
        'slug' => 'balada-lenta-editada',
    ])->assertRedirect(route('admin.categories.index', 'music'))->assertSessionHasNoErrors();

    expect($subcategory->fresh()->getRawOriginal('slug'))->toBe('balada-lenta-editada');

    $this->put("/admin/dev/categories/{$category->getKey()}", [
        'source' => 'projects',
        'subsection' => 'web',
        'name' => 'Cruzada',
        'slug' => 'cruzada',
    ])->assertNotFound();

    $this->post(route('admin.projects.store', ['section' => 'music', 'subsection' => 'canciones']), [
        'kind' => 'baladas',
        'subcategory_id' => $subcategory->getKey(),
        'title' => 'Balada de prueba',
        'slug' => '',
        'summary' => 'Resumen.',
        'body' => 'Cuerpo.',
        'published' => '1',
    ])->assertRedirect(route('admin.projects.index', ['section' => 'music', 'subsection' => 'canciones']))->assertSessionHasNoErrors();

    $project = MusicProject::query()->where('slug', 'balada-de-prueba')->firstOrFail();

    expect($project->kind)->toBe('baladas')
        ->and($project->subcategory_id)->toBe($subcategory->getKey());

    $this->put("/admin/music/categories/{$category->getKey()}", [
        'source' => 'projects',
        'subsection' => 'canciones',
        'name' => 'Baladas nuevas',
        'slug' => 'baladas-renombradas',
    ])->assertRedirect(route('admin.categories.index', 'music'))->assertSessionHasNoErrors();

    expect($project->fresh()->kind)->toBe('baladas-renombradas');

    $this->delete("/admin/music/categories/{$category->getKey()}")
        ->assertRedirect(route('admin.categories.index', 'music'))
        ->assertSessionHas('error');

    expect(MusicCategory::query()->find($category->getKey()))->not->toBeNull();

    $this->delete("/admin/music/categories/{$category->getKey()}/subcategories/{$subcategory->getKey()}")
        ->assertRedirect(route('admin.categories.index', 'music'))
        ->assertSessionHas('error');

    expect($project->fresh()->subcategory_id)->toBe($subcategory->getKey())
        ->and($category->subcategories()->whereKey($subcategory->getKey())->exists())->toBeTrue();

    $project->delete();

    $this->delete("/admin/music/categories/{$category->getKey()}")
        ->assertRedirect(route('admin.categories.index', 'music'))
        ->assertSessionHas('error');

    expect(MusicCategory::query()->find($category->getKey()))->not->toBeNull();

    $this->delete("/admin/music/categories/{$category->getKey()}/subcategories/{$subcategory->getKey()}")
        ->assertRedirect(route('admin.categories.index', 'music'))
        ->assertSessionHas('status');

    expect($category->subcategories()->whereKey($subcategory->getKey())->exists())->toBeFalse();

    $this->delete("/admin/music/categories/{$category->getKey()}")
        ->assertRedirect(route('admin.categories.index', 'music'))
        ->assertSessionHas('status');

    expect(MusicCategory::query()->find($category->getKey()))->toBeNull();
});

it('guides creation from section to subsection to category and subcategory', function () {
    $this->actingAs(taxonomyAdmin());

    $track = MusicCategory::query()
        ->where('source', 'projects')
        ->where('subsection', 'canciones')
        ->where('slug', 'track')
        ->firstOrFail();

    $subcategory = $track->subcategories()->create([
        'slug' => 'acustica',
        'name' => 'Acústica',
        'name_en' => 'Acoustic',
        'sort_order' => 0,
    ]);

    $this->get('/admin/create')->assertOk()->assertSee('Crear')->assertSee('Canciones');
    $this->get('/admin/create?section=music&subsection=canciones')->assertOk()
        ->assertSee('Canciones')
        ->assertSee('Canción')
        ->assertSee('Acústica');

    $this->get('/admin/create/go?'.http_build_query([
        'section' => 'music',
        'subsection' => 'canciones',
        'category' => 'track',
        'subcategory' => $subcategory->getKey(),
    ]))->assertRedirect(route('admin.projects.create', [
        'section' => 'music',
        'subsection' => 'canciones',
        'category' => 'track',
        'subcategory' => $subcategory->getKey(),
    ]));

    $this->get('/admin/create/go?'.http_build_query([
        'section' => 'dev',
        'subsection' => 'blog',
        'category' => 'ia',
    ]))->assertRedirect(route('admin.posts.create', ['section' => 'dev', 'category' => 'ia']));

    $this->get('/admin/create/go?'.http_build_query([
        'section' => 'politics',
        'subsection' => 'ensayos',
        'category' => 'essay',
    ]))->assertRedirect(route('admin.writings.create', ['subsection' => 'ensayos', 'category' => 'essay']));

    $maxBefore = (int) MusicProject::query()->max('sort_order');

    $this->post(route('admin.projects.store', ['section' => 'music', 'subsection' => 'canciones']), [
        'kind' => 'track',
        'subcategory_id' => $subcategory->getKey(),
        'title' => 'Canción desde el asistente',
        'slug' => '',
        'summary' => 'Resumen.',
        'body' => 'Cuerpo.',
        'published' => '1',
    ])->assertRedirect(route('admin.projects.index', ['section' => 'music', 'subsection' => 'canciones']))->assertSessionHasNoErrors();

    $project = MusicProject::query()->where('slug', 'cancion-desde-el-asistente')->firstOrFail();

    expect($project->subcategory_id)->toBe($subcategory->getKey())
        ->and($project->sort_order)->toBe($maxBefore + 1);

    $production = MusicCategory::query()
        ->where('source', 'projects')
        ->where('subsection', 'produccion')
        ->where('slug', 'production')
        ->firstOrFail();

    $this->post(route('admin.projects.store', ['section' => 'music', 'subsection' => 'produccion']), [
        'kind' => 'production',
        'subcategory_id' => $subcategory->getKey(),
        'title' => 'Subcategoría cruzada',
        'slug' => '',
        'summary' => 'Resumen.',
        'body' => 'Cuerpo.',
    ])->assertSessionHasErrors('subcategory_id');

    expect($production->subcategories()->count())->toBe(0);

    $maxPostOrder = (int) DevPost::query()->max('sort_order');

    $this->post(route('admin.posts.store', 'dev'), [
        'topic' => 'ia',
        'title' => 'Entrada con orden automático',
        'slug' => '',
        'summary' => 'Resumen.',
        'body' => 'Cuerpo.',
    ])->assertRedirect(route('admin.posts.index', 'dev'))->assertSessionHasNoErrors();

    expect(DevPost::query()->where('slug', 'entrada-con-orden-automatico')->firstOrFail()->sort_order)
        ->toBe($maxPostOrder + 1);
});

it('searches published content per section in the frontoffice and every item in the backoffice', function () {
    $this->seed();

    $this->get('/desarrollo/buscar?q='.urlencode('Laravel'))
        ->assertOk()
        ->assertSee('Laravel sin magia');

    $this->get('/musica/buscar?q='.urlencode('Laravel'))
        ->assertOk()
        ->assertSee('No encontramos contenido publicado');

    $this->get('/en/desarrollo/buscar?q='.urlencode('Laravel'))
        ->assertOk()
        ->assertSee('Search');

    $draft = DevPost::query()->create([
        'topic' => 'ia',
        'title' => 'Borrador secreto de búsqueda',
        'slug' => 'borrador-secreto-de-busqueda',
        'summary' => 'Resumen del borrador.',
        'body' => 'Cuerpo del borrador.',
        'sort_order' => 99,
        'published_at' => null,
    ]);

    $this->get('/desarrollo/buscar?q=secreto')->assertOk()->assertDontSee('Borrador secreto de búsqueda');

    $this->get('/admin/search?section=dev&q=secreto')->assertRedirect(route('admin.dashboard'));
    $this->get('/admin/create')->assertRedirect(route('admin.dashboard'));
    $this->get('/admin/music/categories')->assertRedirect(route('admin.dashboard'));

    $this->actingAs(taxonomyAdmin());

    $this->get('/admin/search?section=dev&q=secreto')->assertOk()->assertSee('Borrador secreto de búsqueda');
    $this->get('/admin/dev/posts?q=secreto')->assertOk()->assertSee('Borrador secreto de búsqueda');
    $this->get('/admin/dev/posts?q=Laravel')->assertOk()->assertSee('Laravel sin magia');
    $this->get('/admin/search?section=music&q=secreto')->assertOk()->assertSee('0 resultados');

    expect($draft->published_at)->toBeNull()
        ->and((int) config('debugbar.enabled'))->toBe(0);
});
