<?php

use Illuminate\Support\Facades\Route;

it('renders the custom red and black error page for unknown routes', function () {
    $response = $this->get('/ruta-que-no-existe');

    $response->assertNotFound();
    $response->assertSee('404');
    $response->assertSee('Esta página no existe.');
    $response->assertSee('#ef2b3d', false);
    $response->assertSee('#09090b', false);
    $response->assertSee('Volver al inicio');
});

it('renders a tailored red and black error page for every http error status', function (int $status, string $title) {
    Route::get("/_test-error-{$status}", fn () => abort($status));

    $response = $this->get("/_test-error-{$status}");

    $response->assertStatus($status);
    $response->assertSee("Error {$status}");
    $response->assertSee($title);
    $response->assertSee('#ef2b3d', false);
    $response->assertSee('#09090b', false);
})->with([
    '400' => [400, 'Solicitud inválida.'],
    '401' => [401, 'No autorizado.'],
    '402' => [402, 'Pago requerido.'],
    '403' => [403, 'Acceso denegado.'],
    '405' => [405, 'Método no permitido.'],
    '419' => [419, 'La sesión expiró.'],
    '429' => [429, 'Demasiadas solicitudes.'],
    '500' => [500, 'Algo salió mal de nuestro lado.'],
    '503' => [503, 'Servicio no disponible temporalmente.'],
]);
