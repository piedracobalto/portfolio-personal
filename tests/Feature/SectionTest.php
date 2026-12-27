<?php

beforeEach(function () {
    $this->seed();
});

it('renders each section landing with its own about profile and works', function (string $slug, string $accent, string $headline, string $blockTitle, string $otherHeadline) {
    $response = $this->get("/{$slug}");

    $response->assertOk();
    $response->assertSee('id="sobre-mi"', false);
    $response->assertSee('bg-ink text-paper', false);
    $response->assertSee('surface-tinted', false);
    $response->assertSee("data-section=\"{$accent}\"", false);
    $response->assertSee("--accent: var(--color-accent-{$accent})", false);
    $response->assertSee($headline);
    $response->assertSee($blockTitle);
    $response->assertDontSee($otherHeadline);
})->with([
    'música' => [
        'musica',
        'music',
        'Música, grabación y producción.',
        'La escucha',
        'Software web, herramientas propias y automatización.',
    ],
    'desarrollo' => [
        'desarrollo',
        'dev',
        'Desarrollador Backend, DevOps e IA.',
        'Backend, DevOps e IA',
        'Investigación en políticas públicas, tecnología e inteligencia artificial.',
    ],
    'ciencia política' => [
        'ciencia-politica',
        'politics',
        'Investigación en políticas públicas, tecnología e inteligencia artificial.',
        'Tecnología, Estado e inteligencia artificial',
        'Música, grabación y producción.',
    ],
]);

it('shows the cv content in the corresponding section about me', function () {
    $dev = $this->get('/desarrollo');
    $dev->assertOk();
    $dev->assertSee('Auditoría General de la Ciudad de Buenos Aires');
    $dev->assertSee('Docente Universitario');
    $dev->assertSee('UADE');
    $dev->assertSee('Django');
    $dev->assertSee('Raúl Scalabrini Ortiz');
    $dev->assertSee('LPI 701');
    $dev->assertSee('Inglés (B2)');
    $dev->assertSee('Enseñar para construir mejor');
    $dev->assertSee('planificar', false);
    $dev->assertSee('antes de construir');
    $dev->assertSee('escuchar');
    $dev->assertSee('explicar');
    $dev->assertDontSee('Astor Piazzolla');
    $dev->assertDontSee('Licenciatura en Ciencia Política');

    $music = $this->get('/musica');
    $music->assertOk();
    $music->assertSee('Astor Piazzolla');
    $music->assertSee('Manuel de Falla');
    $music->assertSee('Docencia de música');
    $music->assertSee('nivel inicial, primaria, secundaria y superior');
    $music->assertSee('La docencia atraviesa mi forma de producir');
    $music->assertSee('planificar', false);
    $music->assertSee('cada etapa del proceso');
    $music->assertSee('escuchar');
    $music->assertSee('explicar');
    $music->assertDontSee('Auditoría General de la Ciudad de Buenos Aires');

    $politics = $this->get('/ciencia-politica');
    $politics->assertOk();
    $politics->assertSee('Licenciatura en Ciencia Política');
    $politics->assertSee('Universidad de Buenos Aires (UBA), 2014–2018');
    $politics->assertSee('Enseñar para investigar mejor');
    $politics->assertSee('Docente Universitario en UADE desde 2023.');
    $politics->assertSee('planificar', false);
    $politics->assertSee('investigaciones y exposiciones con método');
    $politics->assertSee('escuchar', false);
    $politics->assertSee('posiciones y fuentes antes de concluir');
    $politics->assertSee('explicar', false);
    $politics->assertSee('ideas complejas de ciencia política');
    $politics->assertSee('profile-blocks--plain', false);
    $politics->assertDontSee('docente de música');
    $politics->assertDontSee('III.');
    $politics->assertDontSee('Auditoría General de la Ciudad de Buenos Aires');
});

it('returns 404 for unknown section slugs', function () {
    $this->get('/seccion-inexistente')->assertNotFound();
});

it('shows the corrected music profile copy', function () {
    $this->seed();

    $response = $this->get('/musica');

    $response->assertOk();
    $response->assertSee('Música, grabación y producción.');
    $response->assertSee('de la primera idea al máster');
    $response->assertSee('De la idea a poder escucharlo');
    $response->assertSee('Todas las etapas son igual de importantes para hacer una obra musical.');
    $response->assertSee('La escucha');
    $response->assertSee('Grabación, edición, mezcla y masterización al servicio de la obra musical y del artista.');
    $response->assertSee('Cada proyecto tiene sus características únicas que deben ser analizadas para luego materializarlas.');
    $response->assertSee('Desarrollo personalizado de plugins');
    $response->assertSee('masterizo');
    $response->assertDontSee('mastérico');
    $response->assertDontSee('en Reaper.');
    $response->assertDontSee('Reaper como centro de todo');
    $response->assertDontSee('Plugins propios');
    $response->assertDontSee('del primer take a la mezcla final');
});

it('gives each section its own distinct landing layout and details', function () {
    $music = $this->get('/musica');
    $music->assertOk();
    $music->assertSee('music-hero', false);
    $music->assertSee('waveform__bar', false);
    $music->assertSee('music-hero__vinyl', false);
    $music->assertSee('music-hero__panel', false);
    $music->assertSee('music-wave-live', false);
    $music->assertSee('music-row', false);
    $music->assertSee('music-works', false);
    $music->assertSee('music-chain', false);
    $music->assertSee('Cadena de producción');
    $music->assertSee('Masterización');
    $music->assertSee('Formación y docencia');
    $music->assertSee('Repertorio');
    $music->assertDontSee('Lado A');
    $music->assertDontSee('Lado B');

    $dev = $this->get('/desarrollo');
    $dev->assertOk();
    $dev->assertSee('dev-terminal', false);
    $dev->assertSee('~/desarrollo/sobre-mi.md', false);
    $dev->assertSee('[web_app]', false);
    $dev->assertSee('dev-net', false);
    $dev->assertSee('ping portfolio.dev');
    $dev->assertSee('conectado · 12 ms');
    $dev->assertSee('profile-blocks--plain', false);
    $dev->assertSee('Proyectos');

    $politics = $this->get('/ciencia-politica');
    $politics->assertOk();
    $politics->assertSee('politics-abstract', false);
    $politics->assertSee('politics-hemicycle', false);
    $politics->assertSee('politics-dossier', false);
    $politics->assertSee('Objeto');
    $politics->assertSee('Método');
    $politics->assertSee('Enfoque');
    $politics->assertSee('Resumen');
    $politics->assertSee('Investigaciones y proyectos');
});
