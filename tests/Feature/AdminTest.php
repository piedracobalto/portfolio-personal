<?php

use App\Models\Dev\Post as DevPost;
use App\Models\Dev\Profile;
use App\Models\Dev\Project as DevProject;
use App\Models\Dev\SocialLink as DevSocialLink;
use App\Models\Music\Post as MusicPost;
use App\Models\Music\Project as MusicProject;
use App\Models\Politics\SocialLink as PoliticsSocialLink;
use App\Models\Politics\Writing;
use App\Models\User;

beforeEach(function () {
    $this->seed();
});

function adminUser(): User
{
    return User::query()->where('email', 'admin@portfolio.test')->firstOrFail();
}

it('shows the login form at /admin for guests and validates credentials', function () {
    $this->get('/admin')->assertOk()->assertSee('Ingresar');
    $this->get('/admin/login')->assertRedirect(route('admin.dashboard'));
    $this->get('/admin/dev/posts')->assertRedirect(route('admin.dashboard'));
    $this->get('/admin/dev/posts/create')->assertRedirect(route('admin.dashboard'));

    $this->post('/admin/login', [
        'login' => 'administrador-pedro-cuomo-ghio',
        'password' => 'incorrecta',
    ])->assertSessionHasErrors('login');

    $this->assertGuest();

    $this->post('/admin/login', [
        'login' => 'administrador-pedro-cuomo-ghio',
        'password' => 'portfoliopersonalprofesional',
    ])->assertRedirect(route('admin.posts.create', 'dev'));

    $this->assertAuthenticated();

    $this->post('/admin/logout');

    $this->post('/admin/login', [
        'login' => 'admin@portfolio.test',
        'password' => 'portfoliopersonalprofesional',
    ])->assertRedirect(route('admin.dashboard'));

    $this->assertAuthenticated();
});

it('shows the dashboard and the admin pages for every section', function () {
    $this->actingAs(adminUser());

    $this->get('/admin')->assertOk()->assertSee('Todas las secciones')->assertSee('Música')->assertSee('Desarrollo')->assertSee('Ciencia Política');

    $this->get('/admin/dev/posts')->assertOk()->assertSee('Entradas del blog')->assertSee('Laravel sin magia: límites claros entre capas');
    $this->get('/admin/dev/projects')->assertOk()->assertSee('Obras y proyectos')->assertSee('Sistema de gestión de expedientes');
    $this->get('/admin/dev/profile')->assertOk()->assertSee('Perfil de la sección')->assertSee('Backend, DevOps e IA');

    $this->get('/admin/music/posts')->assertOk()->assertSee('Cómo preparar una sesión de mezcla antes de tocar un fader');
    $this->get('/admin/music/projects')->assertOk()->assertSee('Luz de invierno');

    $this->get('/admin/politics/writings')->assertOk()->assertSee('Informes, ensayos y artículos')->assertSee('Gobierno digital y capacidad estatal: informe de avance');
    $this->get('/admin/politics/posts')->assertOk()->assertSee('Representación, rendición de cuentas y el problema de la confianza');

    $this->get('/admin/inexistente/posts')->assertNotFound();
    $this->get('/admin/music/writings')->assertNotFound();
    $this->get('/admin/dev/writings')->assertNotFound();

    $this->post('/admin/logout')->assertRedirect(route('admin.dashboard'));
    $this->assertGuest();
});

it('creates a blog post from the admin in both languages and publishes it', function () {
    $this->actingAs(adminUser());

    $response = $this->post(route('admin.posts.store', 'dev'), [
        'topic' => 'ia',
        'title' => 'Pruebas que explican el porqué',
        'title_en' => 'Tests that explain why',
        'slug' => '',
        'summary' => 'Resumen en español.',
        'summary_en' => 'Summary in English.',
        'body' => "## Primera parte\n\nContenido en español.",
        'body_en' => "## First part\n\nContent in English.",
        'published' => '1',
    ]);

    $response->assertRedirect(route('admin.posts.index', 'dev'));
    $response->assertSessionHasNoErrors();

    $post = DevPost::query()->where('slug', 'pruebas-que-explican-el-porque')->firstOrFail();

    expect($post->title)->toBe('Pruebas que explican el porqué')
        ->and($post->title_en)->toBe('Tests that explain why')
        ->and($post->published_at)->not->toBeNull();

    $this->get('/desarrollo/blog')->assertOk()->assertSee('Pruebas que explican el porqué');
    $this->get('/en/desarrollo/blog')->assertOk()->assertSee('Tests that explain why');
    $this->get('/desarrollo/blog/pruebas-que-explican-el-porque')->assertOk()->assertSee('Contenido en español.');
    $this->get('/en/desarrollo/blog/pruebas-que-explican-el-porque')->assertOk()->assertSee('Content in English.');

    $this->post(route('admin.posts.store', 'dev'), [
        'topic' => 'ia',
        'title' => '',
        'summary' => 'Resumen.',
        'body' => 'Cuerpo.',
    ])->assertSessionHasErrors('title');

    $this->post(route('admin.posts.store', 'dev'), [
        'topic' => 'ia',
        'title' => 'Otra entrada',
        'slug' => 'pruebas-que-explican-el-porque',
        'summary' => 'Resumen.',
        'body' => 'Cuerpo.',
    ])->assertSessionHasErrors('slug');
});

it('updates, toggles and deletes posts while isolating every section database', function () {
    $this->actingAs(adminUser());

    $devPost = DevPost::query()->where('slug', 'agentes-de-ia-que-delegar-y-que-no')->firstOrFail();
    $musicPost = MusicPost::query()->where('slug', 'preparar-una-sesion-de-mezcla')->firstOrFail();

    $this->get('/admin/dev/posts')->assertOk()
        ->assertSee('Agentes de IA en el trabajo diario')
        ->assertDontSee('Cómo preparar una sesión de mezcla');

    $this->get(route('admin.posts.edit', ['dev', $musicPost->getKey()]))->assertNotFound();
    $this->put(route('admin.posts.update', ['dev', $musicPost->getKey()]), [
        'topic' => 'ia',
        'title' => 'Intento cruzado',
        'summary' => 'Resumen.',
        'body' => 'Cuerpo.',
    ])->assertNotFound();

    $this->put(route('admin.posts.update', ['dev', $devPost->getKey()]), [
        'topic' => 'ia',
        'title' => 'Agentes de IA: versión editada',
        'title_en' => 'AI agents: edited version',
        'slug' => 'agentes-de-ia-que-delegar-y-que-no',
        'summary' => 'Resumen editado.',
        'summary_en' => 'Edited summary.',
        'body' => 'Cuerpo editado.',
        'body_en' => 'Edited body.',
    ])->assertRedirect(route('admin.posts.index', 'dev'));

    expect($devPost->fresh()->title)->toBe('Agentes de IA: versión editada')
        ->and($devPost->fresh()->published_at)->toBeNull();

    $this->get('/desarrollo/blog/agentes-de-ia-que-delegar-y-que-no')->assertNotFound();
    $this->get('/en/desarrollo/blog/agentes-de-ia-que-delegar-y-que-no')->assertNotFound();

    $this->post(route('admin.posts.toggle', ['dev', $devPost->getKey()]))
        ->assertRedirect();

    $this->get('/desarrollo/blog/agentes-de-ia-que-delegar-y-que-no')->assertOk()->assertSee('Agentes de IA: versión editada');
    $this->get('/en/desarrollo/blog/agentes-de-ia-que-delegar-y-que-no')->assertOk()->assertSee('AI agents: edited version');

    $this->delete(route('admin.posts.destroy', ['dev', $devPost->getKey()]))
        ->assertRedirect(route('admin.posts.index', 'dev'));

    expect(DevPost::query()->find($devPost->getKey()))->toBeNull()
        ->and(MusicPost::query()->find($musicPost->getKey()))->not->toBeNull();
});

it('creates, updates, toggles and deletes projects and writings from the admin', function () {
    $this->actingAs(adminUser());

    $this->post(route('admin.projects.store', 'music'), [
        'kind' => 'production',
        'title' => 'Sesión de cuerdas',
        'title_en' => 'Strings session',
        'slug' => '',
        'summary' => 'Resumen.',
        'summary_en' => 'Summary.',
        'body' => 'Cuerpo de la obra.',
        'body_en' => 'Work body.',
        'year' => 2026,
        'role' => 'Producción',
        'role_en' => 'Production',
        'published' => '1',
    ])->assertRedirect(route('admin.projects.index', 'music'))->assertSessionHasNoErrors();

    $project = MusicProject::query()->where('slug', 'sesion-de-cuerdas')->firstOrFail();

    expect($project->kind)->toBe('production')
        ->and($project->title_en)->toBe('Strings session')
        ->and($project->published_at)->not->toBeNull();

    $this->assertDatabaseHas('projects', ['title' => 'Sesión de cuerdas'], 'music');
    $this->assertDatabaseMissing('projects', ['title' => 'Sesión de cuerdas'], 'dev');

    $this->get('/musica/produccion')->assertOk()->assertSee('Sesión de cuerdas');
    $this->get('/en/musica/produccion')->assertOk()->assertSee('Strings session');

    $this->post(route('admin.projects.store', 'music'), [
        'kind' => 'web_app',
        'title' => 'Tipo inválido',
        'summary' => 'Resumen.',
        'body' => 'Cuerpo.',
    ])->assertSessionHasErrors('kind');

    $this->put(route('admin.projects.update', ['music', $project->getKey()]), [
        'kind' => 'production',
        'title' => 'Sesión de cuerdas II',
        'slug' => 'sesion-de-cuerdas',
        'summary' => 'Resumen.',
        'body' => 'Cuerpo.',
        'published' => '1',
    ])->assertRedirect(route('admin.projects.index', 'music'));

    expect($project->fresh()->title)->toBe('Sesión de cuerdas II');

    $this->post(route('admin.projects.toggle', ['music', $project->getKey()]))->assertRedirect();
    expect($project->fresh()->published_at)->toBeNull();
    $this->get('/musica/produccion')->assertDontSee('Sesión de cuerdas II');

    $this->delete(route('admin.projects.destroy', ['music', $project->getKey()]))->assertRedirect();
    expect(MusicProject::query()->find($project->getKey()))->toBeNull();
    expect(DevProject::query()->count())->toBe(3);

    $this->post(route('admin.writings.store'), [
        'kind' => 'essay',
        'title' => 'Ensayo de prueba',
        'title_en' => 'Test essay',
        'slug' => '',
        'summary' => 'Resumen del ensayo.',
        'summary_en' => 'Essay summary.',
        'body' => 'Cuerpo del ensayo.',
        'body_en' => 'Essay body.',
        'published' => '1',
    ])->assertRedirect(route('admin.writings.index'))->assertSessionHasNoErrors();

    $writing = Writing::query()->where('slug', 'ensayo-de-prueba')->firstOrFail();

    $this->get('/ciencia-politica/ensayos')->assertOk()->assertSee('Ensayo de prueba');
    $this->get('/en/ciencia-politica/ensayos')->assertOk()->assertSee('Test essay');

    $this->put(route('admin.writings.update', $writing->getKey()), [
        'kind' => 'report',
        'title' => 'Informe de prueba',
        'slug' => 'ensayo-de-prueba',
        'summary' => 'Resumen.',
        'body' => 'Cuerpo.',
        'published' => '1',
    ])->assertRedirect(route('admin.writings.index'));

    expect($writing->fresh()->kind)->toBe('report')->and($writing->fresh()->title)->toBe('Informe de prueba');

    $this->post(route('admin.writings.toggle', $writing->getKey()))->assertRedirect();
    expect($writing->fresh()->published_at)->toBeNull();

    $this->delete(route('admin.writings.destroy', $writing->getKey()))->assertRedirect();
    expect(Writing::query()->find($writing->getKey()))->toBeNull();
});

it('edits the about profile and manages ordered blocks per section', function () {
    $this->actingAs(adminUser());

    $this->put(route('admin.profile.update', 'dev'), [
        'headline' => 'Headline editado.',
        'headline_en' => 'Edited headline.',
        'summary' => 'Resumen editado.',
        'summary_en' => 'Edited summary.',
    ])->assertRedirect(route('admin.profile.edit', 'dev'))->assertSessionHasNoErrors();

    $this->get('/desarrollo')->assertOk()->assertSee('Headline editado.')->assertSee('Resumen editado.');
    $this->get('/en/desarrollo')->assertOk()->assertSee('Edited headline.')->assertSee('Edited summary.');

    $this->post(route('admin.profile.blocks.store', 'dev'), [
        'kicker' => 'NOTA',
        'kicker_en' => 'NOTE',
        'title' => 'Bloque nuevo',
        'title_en' => 'New block',
        'body' => 'Contenido del bloque nuevo.',
        'body_en' => 'New block content.',
    ])->assertRedirect(route('admin.profile.edit', 'dev'))->assertSessionHasNoErrors();

    $devProfile = Profile::current();
    $block = $devProfile->blocks()->where('title', 'Bloque nuevo')->firstOrFail();

    expect($block->sort_order)->toBe($devProfile->blocks()->count() - 1);

    $this->get('/desarrollo')->assertOk()->assertSee('Bloque nuevo');
    $this->get('/en/desarrollo')->assertOk()->assertSee('New block')->assertSee('New block content.');

    $lastBlock = $devProfile->blocks()->reorder()->orderByDesc('sort_order')->firstOrFail();
    $previous = $devProfile->blocks()->reorder()->orderByDesc('sort_order')->skip(1)->firstOrFail();

    $this->post(route('admin.profile.blocks.move', ['dev', $lastBlock->getKey()]), [
        'direction' => 'up',
    ])->assertRedirect(route('admin.profile.edit', 'dev'));

    expect($lastBlock->fresh()->sort_order)->toBe($previous->sort_order)
        ->and($previous->fresh()->sort_order)->toBe($lastBlock->sort_order);

    $this->put(route('admin.profile.blocks.update', ['dev', $block->getKey()]), [
        'kicker' => 'NOTA',
        'title' => 'Bloque actualizado',
        'body' => 'Contenido actualizado.',
    ])->assertRedirect(route('admin.profile.edit', 'dev'));

    expect($block->fresh()->title)->toBe('Bloque actualizado');

    $musicProfile = App\Models\Music\Profile::current();
    $this->put(route('admin.profile.blocks.update', ['music', $block->getKey()]), [
        'title' => 'Cruzado',
        'body' => 'Cruzado.',
    ])->assertNotFound();
    $this->delete(route('admin.profile.blocks.destroy', ['music', $block->getKey()]))->assertNotFound();
    expect($musicProfile->blocks()->where('title', 'Cruzado')->exists())->toBeFalse();

    $this->delete(route('admin.profile.blocks.destroy', ['dev', $block->getKey()]))
        ->assertRedirect(route('admin.profile.edit', 'dev'));

    expect(Profile::current()->blocks()->whereKey($block->getKey())->exists())->toBeFalse();
});

it('lists every subsection in the admin and scopes each crud to its subsection', function () {
    $this->actingAs(adminUser());

    $music = $this->get('/admin/music/projects?subsection=canciones');
    $music->assertOk();
    $music->assertSee('Canciones');
    $music->assertSee('Producción');
    $music->assertSee('Plugins');
    $music->assertSee('Blog');
    $music->assertSee('Sobre mí');
    $music->assertSee('Footer');
    $music->assertSee('Luz de invierno');
    $music->assertDontSee('Cuaderno de campo');
    $music->assertDontSee('Saturador de cinta S-01');

    $web = $this->get('/admin/dev/projects?subsection=web');
    $web->assertOk();
    $web->assertSee('Sistema de gestión de expedientes');
    $web->assertDontSee('Kit de herramientas de línea de comandos');

    $ensayos = $this->get('/admin/politics/writings?subsection=ensayos');
    $ensayos->assertOk();
    $ensayos->assertSee('Informes');
    $ensayos->assertSee('Ensayos');
    $ensayos->assertSee('Líneas');
    $ensayos->assertSee('Agentes de IA en la investigación social: notas metodológicas');
    $ensayos->assertDontSee('Gobierno digital y capacidad estatal: informe de avance');

    $lineas = $this->get('/admin/politics/projects?subsection=lineas');
    $lineas->assertOk();
    $lineas->assertSee('Gobierno digital y capacidad estatal');
    $lineas->assertDontSee('Observatorio de compras públicas');

    $this->get('/admin/dev/projects?subsection=blog')->assertNotFound();
    $this->get('/admin/dev/projects?subsection=inexistente')->assertNotFound();
    $this->get('/admin/politics/writings?subsection=lineas')->assertNotFound();

    $this->post('/admin/dev/projects?subsection=arquitectura', [
        'kind' => 'tool',
        'title' => 'Tipo fuera de la subsección',
        'summary' => 'Resumen.',
        'body' => 'Cuerpo.',
    ])->assertSessionHasErrors('kind');

    $this->post('/admin/dev/projects?subsection=arquitectura', [
        'kind' => 'architecture',
        'title' => 'Arquitectura de ejemplo',
        'title_en' => 'Example architecture',
        'slug' => '',
        'summary' => 'Resumen.',
        'summary_en' => 'Summary.',
        'body' => 'Cuerpo.',
        'body_en' => 'Body.',
        'published' => '1',
    ])->assertRedirect(route('admin.projects.index', ['section' => 'dev', 'subsection' => 'arquitectura']))->assertSessionHasNoErrors();

    $this->get('/desarrollo/arquitectura')->assertOk()->assertSee('Arquitectura de ejemplo');
    $this->get('/en/desarrollo/arquitectura')->assertOk()->assertSee('Example architecture');

    $this->post('/admin/politics/writings?subsection=informes', [
        'kind' => 'essay',
        'title' => 'Tipo fuera de informes',
        'summary' => 'Resumen.',
        'body' => 'Cuerpo.',
    ])->assertSessionHasErrors('kind');

    $this->post('/admin/politics/writings?subsection=informes', [
        'kind' => 'report',
        'title' => 'Informe de ejemplo',
        'slug' => '',
        'summary' => 'Resumen.',
        'body' => 'Cuerpo.',
        'published' => '1',
    ])->assertRedirect(route('admin.writings.index', ['subsection' => 'informes']))->assertSessionHasNoErrors();

    $this->get('/ciencia-politica/informes')->assertOk()->assertSee('Informe de ejemplo');
});

it('edits the footer and contact details per section and shows them on the public site', function () {
    $this->actingAs(adminUser());

    $this->get('/admin/dev/footer')->assertOk()->assertSee('Footer de la sección')->assertSee('pcg.4433@gmail.com');

    $this->put('/admin/dev/footer', [
        'footer_heading' => 'Hablemos de código.',
        'footer_heading_en' => 'Let us talk code.',
        'footer_text' => 'Escribime a desarrollo.',
        'footer_text_en' => 'Write to development.',
        'footer_tagline' => 'Desarrollo: código y automatización.',
        'footer_tagline_en' => 'Development: code and automation.',
        'contact_email' => 'dev@example.com',
        'contact_github_url' => 'https://github.com/dev-example',
        'contact_linkedin_url' => 'https://www.linkedin.com/in/dev-example',
    ])->assertRedirect(route('admin.footer.edit', 'dev'))->assertSessionHasNoErrors();

    $this->assertDatabaseHas('profiles', [
        'contact_email' => 'dev@example.com',
        'footer_heading' => 'Hablemos de código.',
    ], 'dev');
    $this->assertDatabaseHas('profiles', ['contact_email' => 'pcg.4433@gmail.com'], 'music');
    $this->assertDatabaseHas('profiles', ['contact_email' => 'pcg.4433@gmail.com'], 'politics');

    $dev = $this->get('/desarrollo');
    $dev->assertOk();
    $dev->assertSee('Hablemos de código.');
    $dev->assertSee('Escribime a desarrollo.');
    $dev->assertSee('Desarrollo: código y automatización.');
    $dev->assertSee('dev@example.com');
    $dev->assertSee('https://github.com/dev-example', false);
    $dev->assertSee('https://www.linkedin.com/in/dev-example', false);
    $dev->assertDontSee('pcg.4433@gmail.com');
    $dev->assertDontSee('Hablemos de música.');

    $devEn = $this->get('/en/desarrollo');
    $devEn->assertOk();
    $devEn->assertSee('Let us talk code.');
    $devEn->assertSee('Write to development.');
    $devEn->assertSee('Development: code and automation.');
    $devEn->assertSee('dev@example.com');

    $music = $this->get('/musica');
    $music->assertOk();
    $music->assertSee('Hablemos de música.');
    $music->assertSee('pcg.4433@gmail.com');
    $music->assertDontSee('Hablemos de código.');
    $music->assertDontSee('dev@example.com');

    $this->put('/admin/dev/footer', [
        'footer_heading' => 'Hablemos de código.',
        'footer_text' => 'Escribime a desarrollo.',
        'contact_email' => 'no-es-un-email',
    ])->assertSessionHasErrors('contact_email');
});

it('manages social links per section from the footer and shows them with their logo on the public site', function () {
    $this->actingAs(adminUser());

    $this->get('/admin/politics/footer')->assertOk()
        ->assertSee('Redes sociales de la sección')
        ->assertSee('Agregar red social');

    $this->post('/admin/politics/footer/social-links', [
        'platform' => 'youtube',
        'url' => 'https://www.youtube.com/@pedro-cuomo-ghio',
    ])->assertRedirect(route('admin.footer.edit', 'politics'))->assertSessionHasNoErrors();

    $this->post('/admin/politics/footer/social-links', [
        'platform' => 'instagram',
        'url' => 'https://www.instagram.com/pedro.cuomo.ghio/',
    ])->assertRedirect(route('admin.footer.edit', 'politics'))->assertSessionHasNoErrors();

    $youtube = PoliticsSocialLink::query()->where('platform', 'youtube')->firstOrFail();
    $instagram = PoliticsSocialLink::query()->where('platform', 'instagram')->firstOrFail();

    $this->assertDatabaseHas('social_links', ['platform' => 'youtube', 'url' => 'https://www.youtube.com/@pedro-cuomo-ghio'], 'politics');
    $this->assertDatabaseMissing('social_links', ['platform' => 'youtube'], 'dev');
    $this->assertDatabaseMissing('social_links', ['platform' => 'youtube'], 'music');

    $this->get('/admin/politics/footer')->assertOk()
        ->assertSee('https://www.youtube.com/@pedro-cuomo-ghio', false)
        ->assertSee('https://www.instagram.com/pedro.cuomo.ghio/', false);

    $this->post('/admin/politics/footer/social-links', [
        'platform' => 'youtube',
        'url' => 'https://www.youtube.com/@otro',
    ])->assertSessionHasErrors('platform');

    $this->post('/admin/politics/footer/social-links', [
        'platform' => 'tiktok',
        'url' => 'https://www.tiktok.com/@pedro',
    ])->assertSessionHasErrors('platform');

    $this->post('/admin/politics/footer/social-links', [
        'platform' => 'x',
        'url' => 'javascript:alert(1)',
    ])->assertSessionHasErrors('url');

    $politics = $this->get('/ciencia-politica')->assertOk();
    $politics->assertSee('https://www.youtube.com/@pedro-cuomo-ghio', false);
    $politics->assertSee('https://www.instagram.com/pedro.cuomo.ghio/', false);
    $politics->assertSee('YouTube');
    $politics->assertSee('Instagram');
    $politics->assertSee('M23.498 6.186', false);
    $politics->assertSee('M12 0C8.74', false);

    $this->get('/desarrollo')->assertOk()->assertDontSee('https://www.youtube.com/@pedro-cuomo-ghio', false);

    $this->put('/admin/politics/footer/social-links/'.$youtube->getKey(), [
        'platform' => 'x',
        'url' => 'https://x.com/pedro_cuomo',
    ])->assertRedirect(route('admin.footer.edit', 'politics'))->assertSessionHasNoErrors();

    $this->assertDatabaseHas('social_links', ['platform' => 'x', 'url' => 'https://x.com/pedro_cuomo'], 'politics');
    $this->assertDatabaseMissing('social_links', ['platform' => 'youtube'], 'politics');

    $this->put('/admin/politics/footer/social-links/'.$youtube->getKey(), [
        'platform' => 'instagram',
        'url' => 'https://x.com/pedro_cuomo',
    ])->assertSessionHasErrors('platform');

    $politics = $this->get('/ciencia-politica')->assertOk();
    $politics->assertSee('https://x.com/pedro_cuomo', false);
    $politics->assertDontSee('https://www.youtube.com/@pedro-cuomo-ghio', false);

    $this->post('/admin/dev/footer/social-links', [
        'platform' => 'youtube',
        'url' => 'https://www.youtube.com/@dev-example',
    ])->assertRedirect(route('admin.footer.edit', 'dev'))->assertSessionHasNoErrors();

    $devLink = DevSocialLink::query()->where('platform', 'youtube')->firstOrFail();

    $this->put('/admin/politics/footer/social-links/'.$devLink->getKey(), [
        'platform' => 'x',
        'url' => 'https://x.com/cruzado',
    ])->assertNotFound();

    $this->get('/desarrollo')->assertOk()->assertSee('https://www.youtube.com/@dev-example', false);
    $this->get('/musica')->assertOk()->assertDontSee('https://www.youtube.com/@dev-example', false);

    $this->delete('/admin/politics/footer/social-links/'.$instagram->getKey())
        ->assertRedirect(route('admin.footer.edit', 'politics'))->assertSessionHasNoErrors();

    $this->assertDatabaseMissing('social_links', ['id' => $instagram->getKey()], 'politics');
    $this->get('/ciencia-politica')->assertOk()->assertDontSee('https://www.instagram.com/pedro.cuomo.ghio/', false);
});
