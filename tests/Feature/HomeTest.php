<?php

use App\Enums\Section;

it('renders the dark home with the three section buttons in their characteristic colors', function () {
    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('Pedro Cuomo Ghio');
    $response->assertSee('bg-ink', false);
    $response->assertSee('option-tile', false);

    foreach (Section::cases() as $section) {
        $response->assertSee(route('sections.show', $section->slug()), false);
        $response->assertSee($section->shortLabel());
        $response->assertSee("data-section=\"{$section->value}\"", false);
        $response->assertSee("--accent: {$section->accentVar()}", false);
    }

    expect(substr_count($response->getContent(), 'option-tile__sweep'))->toBe(3)
        ->and(substr_count($response->getContent(), '<svg'))->toBe(3);
});

it('keeps the home minimal: no featured work, profiles, contact or public header', function () {
    $this->seed();

    $response = $this->get('/');

    $response->assertOk();
    $response->assertDontSee('Trabajos destacados');
    $response->assertDontSee('Música, grabación y producción en Reaper.');
    $response->assertDontSee('Sistema de gestión de expedientes');
    $response->assertDontSee('Hablemos.');
    $response->assertDontSee('Navegación principal');
    $response->assertDontSee('Saltar al contenido');
});
