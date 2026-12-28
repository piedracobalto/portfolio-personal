<?php

use App\Models\Dev\Project as DevProject;
use App\Models\Music\Project as MusicProject;
use Illuminate\Support\Facades\App;

beforeEach(function () {
    $this->seed();
});

it('renders the english home under /en with a language switch and english links', function () {
    $response = $this->get('/en');

    $response->assertOk();
    $response->assertSee('<html lang="en">', false);
    $response->assertSee('Music, development and political science');
    $response->assertSee('Sections');
    $response->assertSee('Explore');
    $response->assertSee('Antechamber');
    $response->assertSee('Corridor');
    $response->assertSee('loading projects');

    foreach (['Music', 'Development', 'Political Science', 'Songs', 'Tools', 'Reports', 'Essays', 'Lines'] as $label) {
        $response->assertSee($label);
    }

    foreach (['musica', 'desarrollo', 'ciencia-politica'] as $slug) {
        $response->assertSee(route('en.sections.show', $slug), false);
    }

    $response->assertSee('href="'.route('home').'"', false);
    $response->assertDontSee('Música, desarrollo y ciencia política');
    $response->assertDontSee('Explorar');
});

it('serves the three english section landings with translated interface and content', function () {
    $dev = $this->get('/en/desarrollo');
    $dev->assertOk();
    $dev->assertSee('<html lang="en">', false);
    $dev->assertSee('Software development');
    $dev->assertSee('Backend, DevOps and AI Developer.');
    $dev->assertSee('Backend, DevOps and AI');
    $dev->assertSee('Backend, teaching and public management');
    $dev->assertSee('Teaching to build better');
    $dev->assertSee('University Lecturer · UADE');
    $dev->assertSee('LANGUAGES');
    $dev->assertSee('Spanish (native) · English (B2).');
    $dev->assertSee('~/development/about-me.md');
    $dev->assertSee('connected · 12 ms');
    $dev->assertSee('profile-blocks--plain', false);
    $dev->assertSee('Case management system');
    $dev->assertSee('Projects');
    $dev->assertSee("Let's talk software.");
    $dev->assertSee('2026 · Made by Pedro Cuomo Ghio ·');
    $dev->assertDontSee('Desarrollador Backend, DevOps e IA.');
    $dev->assertDontSee('Enseñar para construir mejor');
    $dev->assertDontSee('Sistema de gestión de expedientes');
    $dev->assertDontSee('Hablemos de software.');

    $music = $this->get('/en/musica');
    $music->assertOk();
    $music->assertSee('<html lang="en">', false);
    $music->assertSee('Music and production');
    $music->assertSee('Music, recording and production.');
    $music->assertSee('Production chain');
    $music->assertSee('Mastering');
    $music->assertSee('Education and teaching');
    $music->assertSee('Music production and composition');
    $music->assertSee('Music teaching');
    $music->assertSee('About me');
    $music->assertSee('Repertoire');
    $music->assertSee('Winter Light');
    $music->assertSee('S-01 Tape Saturator');
    $music->assertSee("Let's talk music.");
    $music->assertDontSee('Música, grabación y producción.');
    $music->assertDontSee('Luz de invierno');
    $music->assertDontSee('Hablemos de música.');

    $politics = $this->get('/en/ciencia-politica');
    $politics->assertOk();
    $politics->assertSee('<html lang="en">', false);
    $politics->assertSee('Political Science');
    $politics->assertSee('Research in public policy, technology and artificial intelligence.');
    $politics->assertSee('Summary');
    $politics->assertSee('Object');
    $politics->assertSee('EDUCATION');
    $politics->assertSee('Applied political science');
    $politics->assertSee("Bachelor's Degree in Political Science", false);
    $politics->assertSee('Teaching to research better');
    $politics->assertSee('Research with AI agents');
    $politics->assertSee('Research and projects');
    $politics->assertSee('Digital government and state capacity');
    $politics->assertSee("Let's talk politics.");
    $politics->assertDontSee('Investigación en políticas públicas, tecnología e inteligencia artificial.');
    $politics->assertDontSee('Ciencia política aplicada');
    $politics->assertDontSee('Hablemos de política.');
});

it('localizes subsections and filters the same content under /en', function () {
    $songs = $this->get('/en/musica/canciones');

    $songs->assertOk();
    $songs->assertSee('Songs');
    $songs->assertSee('Song');
    $songs->assertSee('Winter Light');
    $songs->assertDontSee('Field Notebook');
    $songs->assertDontSee('S-01 Tape Saturator');
    $songs->assertSee('Home');

    $this->get('/en/musica/produccion')->assertOk()->assertSee('Field Notebook');
    $this->get('/en/desarrollo/herramientas')->assertOk()->assertSee('Command-line tools kit')->assertSee('Tools');

    $reports = $this->get('/en/ciencia-politica/informes');
    $reports->assertOk();
    $reports->assertSee('Reports');
    $reports->assertSee('Digital government and state capacity: progress report');
    $reports->assertDontSee('AI agents in social research: methodological notes');

    $lines = $this->get('/en/ciencia-politica/lineas');
    $lines->assertOk();
    $lines->assertSee('Lines');
    $lines->assertSee('Digital government and state capacity');
    $lines->assertSee('Research line');
});

it('keeps the language switch on the current page in both directions', function () {
    $spanish = $this->get('/desarrollo');
    $spanish->assertOk();
    $spanish->assertSee('href="'.route('en.sections.show', 'desarrollo').'"', false);
    $spanish->assertSee('hreflang="en"', false);

    $english = $this->get('/en/musica/canciones');
    $english->assertOk();
    $english->assertSee('href="'.route('sections.subsection', ['musica', 'canciones']).'"', false);
    $english->assertSee('hreflang="es"', false);
});

it('renders the error page in english under /en and keeps the back link in the same locale', function () {
    $response = $this->get('/en/ruta-que-no-existe');

    $response->assertNotFound();
    $response->assertSee('<html lang="en">', false);
    $response->assertSee("We couldn't find this page.");
    $response->assertSee('We got lost');
    $response->assertSee('Back to home');
    $response->assertSee('href="'.route('en.home').'"', false);
    $response->assertDontSee('No encontramos esta página.');
});

it('falls back to the base content when an english translation is missing', function () {
    $project = MusicProject::create([
        'kind' => 'track',
        'title' => 'Solo en español',
        'slug' => 'solo-en-espanol',
        'summary' => 'Resumen base.',
        'body' => 'Cuerpo base.',
        'published_at' => now(),
    ]);

    App::setLocale('en');

    expect($project->title)->toBe('Solo en español')
        ->and($project->summary)->toBe('Resumen base.')
        ->and($project->body)->toBe('Cuerpo base.')
        ->and($project->renderedBody())->toContain('Cuerpo base.');

    $devProfile = DevProject::create([
        'kind' => 'tool',
        'title' => 'Base',
        'title_en' => 'English title',
        'slug' => 'base',
        'summary' => 'Base summary.',
        'summary_en' => 'English summary.',
        'body' => 'Base body.',
        'body_en' => 'English body.',
        'published_at' => now(),
    ]);

    expect($devProfile->title)->toBe('English title')
        ->and($devProfile->summary)->toBe('English summary.')
        ->and($devProfile->renderedBody())->toContain('English body.');
});
