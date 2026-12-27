<?php

beforeEach(function () {
    $this->seed();
});

it('renders the home with the three section profiles and featured work', function () {
    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('Pedro Cuomo Ghio');
    $response->assertSee('Música, grabación y producción en Reaper.');
    $response->assertSee('Software web, herramientas propias y automatización.');
    $response->assertSee('Investigación en políticas públicas, tecnología e inteligencia artificial.');
    $response->assertSee('Luz de invierno');
    $response->assertSee('Cuaderno de campo');
    $response->assertSee('Sistema de gestión de expedientes');
    $response->assertSee('Gobierno digital y capacidad estatal');
});

it('shows only featured work on the home and links each area to its section', function () {
    $response = $this->get('/');

    $response->assertDontSee('Saturador de cinta S-01');
    $response->assertDontSee('Notas sobre arquitectura modular');
    $response->assertDontSee('Federalismo y datos abiertos');
    $response->assertSee(route('sections.show', 'musica'), false);
    $response->assertSee(route('sections.show', 'desarrollo'), false);
    $response->assertSee(route('sections.show', 'ciencia-politica'), false);
});

it('presents the three section portals as the home chooser', function () {
    $response = $this->get('/');

    $response->assertSee('Elegí por dónde entrar');
    $response->assertSee('Música y producción');
    $response->assertSee('Desarrollo de software');
    $response->assertSee('Ciencia Política');
    $response->assertSee('Entrar');
    $response->assertSee('Plugin de audio');
    $response->assertSee('Arquitectura');
    $response->assertSee('Asistente');
});

it('shows the neutral home statement from core settings', function () {
    $response = $this->get('/');

    $response->assertSee('Música, software y políticas públicas: tres oficios, tres formas de mirar el mismo mundo.');
});
