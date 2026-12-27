<?php

use Illuminate\Support\Facades\Route;

it('renders the custom red and black error page for unknown routes', function () {
    $response = $this->get('/ruta-que-no-existe');

    $response->assertNotFound();
    $response->assertSee('404');
    $response->assertSee('Error');
    $response->assertSee('No encontramos esta página.');
    $response->assertSee('Nos perdimos');
    $response->assertDontSee('Ups');
    $response->assertSee('Volver al inicio');
    $response->assertDontSee('aria-label="Secciones"', false);
    $response->assertDontSee('Ciencia Política');
    $response->assertSee('#ef2b3d', false);
    $response->assertSee('#09090b', false);
    $response->assertDontSee('Error HTTP');
    $response->assertDontSee('Error 404');
});

it('renders a tailored red and black error page for every http error status', function (int $status, string $title, string $eyebrow) {
    Route::get("/_test-error-{$status}", fn () => abort($status));

    $response = $this->get("/_test-error-{$status}");

    $response->assertStatus($status);
    $response->assertSee($title);
    $response->assertSee($eyebrow);
    $response->assertSee('#ef2b3d', false);
    $response->assertSee('#09090b', false);
    $response->assertDontSee('Error HTTP');
})->with([
    '400' => [400, 'No pudimos entender tu pedido.', 'Revisemos el enlace'],
    '401' => [401, 'Necesitás iniciar sesión.', 'Contenido privado'],
    '402' => [402, 'Este contenido no está disponible.', 'Algo no salió como esperábamos'],
    '403' => [403, 'No tenés acceso a esta página.', 'Contenido privado'],
    '405' => [405, 'Esta página no se puede abrir así.', 'Algo no salió como esperábamos'],
    '419' => [419, 'Tu sesión expiró.', 'Sesión vencida'],
    '429' => [429, 'Vas demasiado rápido.', 'Un respiro'],
    '500' => [500, 'Algo salió mal de nuestro lado.', 'No es tu culpa'],
    '503' => [503, 'El sitio no está disponible por un momento.', 'No es tu culpa'],
]);
