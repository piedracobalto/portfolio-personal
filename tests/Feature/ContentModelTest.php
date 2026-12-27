<?php

use App\Models\Music\Profile as MusicProfile;
use App\Models\Music\Project as MusicProject;

it('hides drafts from the published scope and orders published work', function () {
    $draft = MusicProject::create([
        'kind' => 'track',
        'title' => 'Borrador',
        'slug' => 'borrador',
        'summary' => 'Todavía sin publicar.',
        'body' => 'Notas privadas.',
        'is_featured' => true,
        'sort_order' => 0,
        'published_at' => null,
    ]);

    $second = MusicProject::create([
        'kind' => 'production',
        'title' => 'Segunda obra',
        'slug' => 'segunda-obra',
        'summary' => 'Publicada después.',
        'body' => 'Contenido.',
        'is_featured' => true,
        'sort_order' => 2,
        'published_at' => now()->subDay(),
    ]);

    $first = MusicProject::create([
        'kind' => 'track',
        'title' => 'Primera obra',
        'slug' => 'primera-obra',
        'summary' => 'Publicada antes.',
        'body' => 'Contenido.',
        'is_featured' => true,
        'sort_order' => 1,
        'published_at' => now()->subDays(2),
    ]);

    expect(MusicProject::published()->ordered()->pluck('id')->all())
        ->toBe([$first->id, $second->id])
        ->and(MusicProject::published()->pluck('id')->all())->not->toContain($draft->id);
});

it('renders markdown bodies without allowing raw html', function () {
    $project = MusicProject::create([
        'kind' => 'track',
        'title' => 'Prueba',
        'slug' => 'prueba',
        'summary' => 'Resumen.',
        'body' => "## Proceso\n\n**Mezcla** limpia.\n\n<script>alert('xss')</script>",
        'published_at' => now(),
    ]);

    $html = $project->renderedBody();

    expect($html)->toContain('<h2>Proceso</h2>')
        ->and($html)->toContain('<strong>Mezcla</strong>')
        ->and($html)->not->toContain('<script>');
});

it('keeps profile blocks ordered by sort_order in its own connection', function () {
    $profile = MusicProfile::create([
        'headline' => 'Perfil de prueba',
        'summary' => 'Resumen del perfil.',
    ]);

    $profile->blocks()->create(['kicker' => 'B', 'body' => 'Segundo', 'sort_order' => 2]);
    $profile->blocks()->create(['kicker' => 'A', 'body' => 'Primero', 'sort_order' => 1]);

    expect(MusicProfile::current()->blocks->pluck('kicker')->all())->toBe(['A', 'B']);
});
