<?php

return [

    'label' => 'Error',
    'brand' => 'Pedro Cuomo Ghio',
    'back_home' => 'Volver al inicio',
    'foot' => 'Si sigue sin funcionar, probá de nuevo en unos minutos.',

    'titles' => [
        400 => 'No pudimos entender tu pedido.',
        401 => 'Necesitás iniciar sesión.',
        402 => 'Este contenido no está disponible.',
        403 => 'No tenés acceso a esta página.',
        404 => 'No encontramos esta página.',
        405 => 'Esta página no se puede abrir así.',
        408 => 'La conexión tardó demasiado.',
        419 => 'Tu sesión expiró.',
        429 => 'Vas demasiado rápido.',
        500 => 'Algo salió mal de nuestro lado.',
        502 => 'Estamos teniendo un problema temporal.',
        503 => 'El sitio no está disponible por un momento.',
        504 => 'La página tardó demasiado en cargar.',
    ],

    'descriptions' => [
        400 => 'Puede que el enlace esté incompleto o que algo se haya copiado mal. Volvé al inicio y probá de nuevo.',
        401 => 'Este contenido es privado. Iniciá sesión para continuar.',
        402 => 'No pudimos mostrarte esta página en este momento. Volvé al inicio para seguir navegando.',
        403 => 'Parece que este contenido es privado o no está disponible para vos. Podés volver al inicio y elegir otra sección.',
        404 => 'Puede que el enlace haya cambiado o que la dirección esté mal escrita. Volvé al inicio y elegí una de las tres secciones.',
        405 => 'Probá entrando desde el inicio o desde el menú de la sección.',
        408 => 'Revisá tu conexión a internet y probá de nuevo.',
        419 => 'Por seguridad, cerramos la sesión después de un tiempo sin actividad. Volvé a intentarlo.',
        429 => 'Hiciste muchas solicitudes seguidas. Esperá unos segundos y probá de nuevo.',
        500 => 'No fue tu culpa. Estamos trabajando para resolverlo; probá de nuevo en unos minutos.',
        502 => 'No pudimos completar la carga. Probá de nuevo en unos minutos.',
        503 => 'Estamos trabajando para volver lo antes posible. Probá de nuevo en unos minutos.',
        504 => 'Puede ser un problema momentáneo. Probá de nuevo en unos minutos.',
    ],

    'eyebrows' => [
        400 => 'Revisemos el enlace',
        401 => 'Contenido privado',
        403 => 'Contenido privado',
        404 => 'Nos perdimos',
        408 => 'Conexión lenta',
        419 => 'Sesión vencida',
        429 => 'Un respiro',
    ],

    'defaults' => [
        'server_title' => 'Algo salió mal de nuestro lado.',
        'client_title' => 'No pudimos mostrar esta página.',
        'server_description' => 'No fue tu culpa. Probá de nuevo en unos minutos.',
        'client_description' => 'Revisá la dirección o volvé al inicio para seguir navegando.',
        'server_eyebrow' => 'No es tu culpa',
        'client_eyebrow' => 'Algo no salió como esperábamos',
    ],

];
