<?php

use App\Enums\Section;

it('renders the dark home with the loading intro and three path panels in their characteristic colors', function () {
    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('Pedro Cuomo Ghio');
    $response->assertSee('bg-ink', false);
    $response->assertSee('gate-preloader', false);
    $response->assertSee('gate-preloader__bars', false);
    $response->assertSee('gate-preloader__slabs', false);
    $response->assertSee('path-panel', false);

    foreach (Section::cases() as $section) {
        $response->assertSee(route('sections.show', $section->slug()), false);
        $response->assertSee($section->shortLabel());
        $response->assertSee($section->tagline());
        $response->assertSee("data-section=\"{$section->value}\"", false);
        $response->assertSee("--accent: {$section->accentVar()}", false);
    }

    $content = $response->getContent();

    expect(substr_count($content, 'path-panel__sweep'))->toBe(3)
        ->and(substr_count($content, 'option-tile__icon'))->toBe(3)
        ->and(substr_count($content, 'class="path-panel__motif '))->toBe(3)
        ->and(substr_count($content, 'gate-reveal'))->toBe(4);
});

it('gives each path its own visual motif', function () {
    $response = $this->get('/');

    $response->assertSee('path-panel__motif--waves', false);
    $response->assertSee('&gt;_', false);
    $response->assertSee('§');
});

it('uses a ring table with six differently colored people and a center agreement in the politics reveal and loading scene', function () {
    $html = $this->get('/')->getContent();

    expect(preg_match('/class="path-panel__rosette[^"]*"[^>]*>(.*?)<\/svg>/s', $html, $reveal))->toBe(1)
        ->and(preg_match('/class="scene-politics__rosette"[^>]*>(.*?)<\/svg>/s', $html, $scene))->toBe(1)
        ->and(substr_count($reveal[1], 'path-panel__rosette-ring'))->toBe(1)
        ->and(substr_count($reveal[1], 'path-panel__rosette-diamond'))->toBe(1)
        ->and(substr_count($reveal[1], 'path-panel__rosette-dot'))->toBe(6)
        ->and(substr_count($scene[1], 'scene-politics__rosette-ring'))->toBe(1)
        ->and(substr_count($scene[1], 'scene-politics__rosette-diamond'))->toBe(1)
        ->and(substr_count($scene[1], 'scene-politics__rosette-dot'))->toBe(6);

    foreach ([$reveal[1], $scene[1]] as $svg) {
        preg_match_all('/politics-party-(\d)/', $svg, $parties);

        expect(array_values(array_unique($parties[1])))->toHaveCount(6);
    }

    preg_match_all('/class="politics-party-(\d)"/', $html, $iconParties);

    expect($iconParties[0])->toHaveCount(6)
        ->and(array_values(array_unique($iconParties[1])))->toHaveCount(6);
});

it('includes the themed transition scenes for each path', function () {
    $response = $this->get('/');

    $response->assertSee('id="path-transition"', false);
    $response->assertSee('scene--music', false);
    $response->assertSee('scene--dev', false);
    $response->assertSee('scene--politics', false);
    $response->assertSee('scene-music__wave', false);
    $response->assertSee('scene-dev__boot', false);
    $response->assertSee('scene-politics__room', false);
    $response->assertSee('Antesala');
    $response->assertSee('Pasillo');
    $response->assertSee('Lobby');
    $response->assertSee('negociación · acuerdo');
});

it('reveals each section subsections inside its expanding path panel', function () {
    $response = $this->get('/');

    $response->assertSee('path-panel__reveal', false);
    $response->assertSee('path-panel__wave', false);
    $response->assertSee('$ ls ~/desarrollo');
    $response->assertSee('path-panel__rosette', false);

    foreach (['Canciones', 'Producción', 'Plugins', 'Herramientas', 'Automatización', 'Informes', 'Ensayos', 'Líneas'] as $label) {
        $response->assertSee($label);
    }

    expect(substr_count($response->getContent(), 'class="path-panel__reveal"'))->toBe(3);
});

it('keeps the home minimal: no featured work, profiles, contact or public header', function () {
    $this->seed();

    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('justify-center', false);
    $response->assertDontSee('Tres oficios');
    $response->assertDontSee('Trabajos destacados');
    $response->assertDontSee('Música, grabación y producción.');
    $response->assertDontSee('Sistema de gestión de expedientes');
    $response->assertDontSee('Hablemos.');
    $response->assertDontSee('Navegación principal');
    $response->assertDontSee('Saltar al contenido');
});
