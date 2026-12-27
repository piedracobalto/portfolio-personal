@php
    $status = (int) ($status ?? 500);

    $titles = [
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
    ];

    $descriptions = [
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
    ];

    $eyebrows = [
        400 => 'Revisemos el enlace',
        401 => 'Contenido privado',
        403 => 'Contenido privado',
        404 => 'Nos perdimos',
        408 => 'Conexión lenta',
        419 => 'Sesión vencida',
        429 => 'Un respiro',
    ];

    $title = $titles[$status] ?? ($status >= 500 ? 'Algo salió mal de nuestro lado.' : 'No pudimos mostrar esta página.');
    $description = $descriptions[$status] ?? ($status >= 500
        ? 'No fue tu culpa. Probá de nuevo en unos minutos.'
        : 'Revisá la dirección o volvé al inicio para seguir navegando.');
    $eyebrow = $eyebrows[$status] ?? ($status >= 500 ? 'No es tu culpa' : 'Algo no salió como esperábamos');
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <meta name="theme-color" content="#09090b">
    <title>{{ $title }} — Pedro Cuomo Ghio</title>
    <style>
        :root {
            color-scheme: dark;
            --red: #ef2b3d;
            --black: #09090b;
            --paper: #f7f5f1;
            --muted: #c9c7cf;
            --dim: #77747e;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            min-height: 100%;
            background-color: var(--black);
        }

        body {
            color: var(--paper);
            font-family: ui-sans-serif, system-ui, -apple-system, 'Segoe UI', Roboto, Arial, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        .error {
            display: grid;
            grid-template-columns: minmax(0, 5fr) minmax(0, 7fr);
            min-height: 100svh;
        }

        .error__code-panel {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            padding: clamp(1.5rem, 4vw, 3.5rem);
            background-color: var(--red);
            color: var(--black);
        }

        .error__label {
            margin: 0;
            font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.24em;
            text-transform: uppercase;
        }

        .error__code {
            margin: 0;
            font-family: 'Times New Roman', 'Liberation Serif', Georgia, serif;
            font-size: clamp(7rem, 19vw, 19rem);
            font-weight: 700;
            line-height: 0.78;
            letter-spacing: -0.06em;
        }

        .error__mark {
            align-self: flex-end;
            margin: 0;
            font-family: 'Times New Roman', 'Liberation Serif', Georgia, serif;
            font-size: clamp(3rem, 6vw, 6rem);
            font-weight: 700;
            line-height: 0.8;
        }

        .error__content {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 3rem;
            padding: clamp(1.5rem, 5vw, 4.5rem);
            background-color: var(--black);
        }

        .error__brand {
            margin: 0;
            font-family: 'Times New Roman', 'Liberation Serif', Georgia, serif;
            font-size: 1.35rem;
            color: var(--paper);
        }

        .error__kicker {
            margin: 0 0 1rem;
            color: var(--red);
            font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.22em;
            text-transform: uppercase;
        }

        .error h1 {
            max-width: 14ch;
            margin: 0;
            font-family: 'Times New Roman', 'Liberation Serif', Georgia, serif;
            font-size: clamp(2.4rem, 4.4vw, 4.2rem);
            font-weight: 700;
            line-height: 1.02;
            letter-spacing: -0.02em;
            color: var(--paper);
        }

        .error__desc {
            max-width: 46ch;
            margin: 1.25rem 0 0;
            color: var(--muted);
            font-size: 1.05rem;
            line-height: 1.65;
        }

        .error__actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 1rem 1.5rem;
            margin-top: 2.25rem;
        }

        .error__button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.85rem 1.25rem;
            border: 1px solid var(--red);
            background-color: var(--red);
            color: var(--black);
            font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            text-decoration: none;
            transition: background-color 200ms ease, color 200ms ease;
        }

        .error__button:hover,
        .error__button:focus-visible {
            background-color: var(--black);
            color: var(--red);
        }

        .error__actions nav {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem 1.1rem;
        }

        .error__actions nav a {
            color: var(--paper);
            font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
            font-size: 0.7rem;
            letter-spacing: 0.1em;
            text-decoration: underline;
            text-decoration-color: var(--red);
            text-underline-offset: 5px;
        }

        .error__actions nav a:hover,
        .error__actions nav a:focus-visible {
            color: var(--red);
        }

        .error__foot {
            margin: 0;
            color: var(--dim);
            font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
            font-size: 0.68rem;
            letter-spacing: 0.06em;
        }

        a:focus-visible {
            outline: 2px solid var(--red);
            outline-offset: 3px;
        }

        @media (max-width: 820px) {
            .error {
                grid-template-columns: 1fr;
                grid-template-rows: auto 1fr;
            }

            .error__code-panel {
                min-height: 36svh;
            }

            .error__code {
                font-size: clamp(6rem, 38vw, 11rem);
            }

            .error__mark {
                display: none;
            }

            .error__content {
                gap: 2rem;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            * {
                transition: none !important;
            }
        }
    </style>
</head>
<body>
    <main class="error">
        <section class="error__code-panel" aria-hidden="true">
            <p class="error__label">Ups</p>
            <p class="error__code">{{ $status }}</p>
            <p class="error__mark">×</p>
        </section>

        <section class="error__content">
            <p class="error__brand">Pedro Cuomo Ghio</p>

            <div>
                <p class="error__kicker">{{ $eyebrow }}</p>
                <h1>{{ $title }}</h1>
                <p class="error__desc">{{ $description }}</p>

                <div class="error__actions">
                    <a class="error__button" href="{{ url('/') }}">Volver al inicio</a>
                    <nav aria-label="Secciones">
                        <a href="{{ url('/musica') }}">Música</a>
                        <a href="{{ url('/desarrollo') }}">Desarrollo</a>
                        <a href="{{ url('/ciencia-politica') }}">Ciencia Política</a>
                    </nav>
                </div>
            </div>

            <p class="error__foot">Si sigue sin funcionar, probá de nuevo en unos minutos.</p>
        </section>
    </main>
</body>
</html>
