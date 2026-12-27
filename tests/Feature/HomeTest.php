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

it('uses a fully connected chaotic K7 graph in the politics reveal and loading scene', function () {
    $html = $this->get('/')->getContent();

    expect(preg_match('/class="path-panel__net-edges">(.*?)<\/g>/s', $html, $revealEdges))->toBe(1)
        ->and(substr_count($revealEdges[1], '<path'))->toBe(21)
        ->and(preg_match('/class="path-panel__net-nodes">(.*?)<\/g>/s', $html, $revealNodes))->toBe(1)
        ->and(substr_count($revealNodes[1], '<circle'))->toBe(7)
        ->and(preg_match('/class="scene-politics__edges">(.*?)<\/g>/s', $html, $sceneEdges))->toBe(1)
        ->and(substr_count($sceneEdges[1], '<path'))->toBe(21);

    preg_match_all('/class="scene-politics__node"/', $html, $sceneNodes);

    expect($sceneNodes[0])->toHaveCount(7);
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
    $response->assertSee('relaciones de poder');
});

it('reveals each section subsections inside its expanding path panel', function () {
    $response = $this->get('/');

    $response->assertSee('path-panel__reveal', false);
    $response->assertSee('path-panel__wave', false);
    $response->assertSee('$ ls ~/desarrollo');
    $response->assertSee('path-panel__net', false);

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
    $response->assertDontSee('Música, grabación y producción en Reaper.');
    $response->assertDontSee('Sistema de gestión de expedientes');
    $response->assertDontSee('Hablemos.');
    $response->assertDontSee('Navegación principal');
    $response->assertDontSee('Saltar al contenido');
});
