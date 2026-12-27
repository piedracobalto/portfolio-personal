<?php

beforeEach(function () {
    $this->seed();
});

it('renders every subsection page', function (string $uri) {
    $this->get($uri)->assertOk();
})->with([
    '/musica/canciones',
    '/musica/produccion',
    '/musica/plugins',
    '/desarrollo/web',
    '/desarrollo/herramientas',
    '/desarrollo/arquitectura',
    '/desarrollo/automatizacion',
    '/desarrollo/asistente-publicacion',
    '/ciencia-politica/informes',
    '/ciencia-politica/ensayos',
    '/ciencia-politica/lineas',
]);

it('filters project works by subsection', function () {
    $canciones = $this->get('/musica/canciones');

    $canciones->assertOk();
    $canciones->assertSee('Luz de invierno');
    $canciones->assertDontSee('Cuaderno de campo');
    $canciones->assertDontSee('Saturador de cinta S-01');
    $canciones->assertDontSee('01 publicado');

    $plugins = $this->get('/musica/plugins');

    $plugins->assertOk();
    $plugins->assertSee('Saturador de cinta S-01');
    $plugins->assertDontSee('Luz de invierno');
});

it('lists writings in politics subsections and projects in research lines', function () {
    $informes = $this->get('/ciencia-politica/informes');

    $informes->assertOk();
    $informes->assertSee('Gobierno digital y capacidad estatal: informe de avance');
    $informes->assertDontSee('Agentes de IA en la investigación social: notas metodológicas');

    $ensayos = $this->get('/ciencia-politica/ensayos');

    $ensayos->assertOk();
    $ensayos->assertSee('Agentes de IA en la investigación social: notas metodológicas');
    $ensayos->assertDontSee('Gobierno digital y capacidad estatal: informe de avance');

    $lineas = $this->get('/ciencia-politica/lineas');

    $lineas->assertOk();
    $lineas->assertSee('Gobierno digital y capacidad estatal');
    $lineas->assertDontSee('Observatorio de compras públicas');
});

it('does not show published counters in any subsection header', function (string $uri) {
    $this->get($uri)
        ->assertOk()
        ->assertDontSee('01 publicado')
        ->assertDontSee('publicados');
})->with([
    '/musica/canciones',
    '/desarrollo/web',
    '/ciencia-politica/informes',
]);

it('shows only the current section subsections in the header and never links the brand to home', function (string $uri, string $navLabel, array $expectedLinks, array $forbiddenLinks) {
    $response = $this->get($uri);

    $response->assertOk();
    $response->assertSee($navLabel);
    $response->assertSee('Pedro Cuomo Ghio');
    $response->assertSee('Inicio');
    $response->assertDontSee('>Todo<', false);

    foreach ($expectedLinks as $label) {
        $response->assertSee($label);
    }

    foreach ($forbiddenLinks as $label) {
        $response->assertDontSee($label);
    }

    $response->assertDontSee('href="'.route('home').'"', false);
})->with([
    'música' => [
        '/musica',
        'Subsecciones de Música y producción',
        ['Canciones', 'Producción', 'Plugins'],
        ['Arquitectura', 'Automatización', 'Informes', 'Ensayos'],
    ],
    'desarrollo' => [
        '/desarrollo',
        'Subsecciones de Desarrollo de software',
        ['Web', 'Herramientas', 'Arquitectura', 'Automatización', 'Asistente'],
        ['Plugins', 'Informes', 'Ensayos'],
    ],
    'ciencia política' => [
        '/ciencia-politica',
        'Subsecciones de Ciencia Política',
        ['Informes', 'Ensayos', 'Líneas'],
        ['Plugins', 'Arquitectura', 'Automatización'],
    ],
]);

it('shows the footer credit with the GitHub reference only', function () {
    $response = $this->get('/musica');

    $response->assertOk();
    $response->assertSee('2026 · Hecho por Pedro Cuomo Ghio ·');
    $response->assertSee('https://github.com/piedracobalto/portfolio-personal', false);
    $response->assertSee('GitHub');
    $response->assertDontSee('Laravel · PostgreSQL');
});

it('shows a footer about the current section topic only', function (string $uri, string $heading, string $text, array $otherHeadings) {
    $response = $this->get($uri);

    $response->assertOk();
    $response->assertSee($heading);
    $response->assertSee($text);
    $response->assertDontSee('Música y producción, desarrollo de software y ciencia política.');
    $response->assertDontSee('Para propuestas de producción, proyectos de software o investigación, escribime.');

    foreach ($otherHeadings as $other) {
        $response->assertDontSee($other);
    }
})->with([
    'música' => [
        '/musica',
        'Hablemos de música.',
        '¿Tenés una canción, un EP o una mezcla en marcha? Escribime para coordinar producción, grabación, mezcla o desarrollo de plugins de audio.',
        ['Hablemos de software.', 'Hablemos de política.'],
    ],
    'desarrollo' => [
        '/desarrollo',
        'Hablemos de software.',
        '¿Tenés una aplicación, una herramienta o un proceso para automatizar? Escribime y vemos por dónde empezar.',
        ['Hablemos de música.', 'Hablemos de política.'],
    ],
    'ciencia política' => [
        '/ciencia-politica',
        'Hablemos de política.',
        '¿Buscás colaborar en una investigación, un informe o un análisis de políticas públicas? Escribime.',
        ['Hablemos de música.', 'Hablemos de software.'],
    ],
    'subsección de música' => [
        '/musica/canciones',
        'Hablemos de música.',
        '¿Tenés una canción, un EP o una mezcla en marcha? Escribime para coordinar producción, grabación, mezcla o desarrollo de plugins de audio.',
        ['Hablemos de software.', 'Hablemos de política.'],
    ],
]);
