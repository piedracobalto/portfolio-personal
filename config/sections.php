<?php

return [

    'music' => [
        'label' => 'Música y producción',
        'short_label' => 'Música',
        'tagline' => 'Canciones, producción y plugins de audio.',
        'slug' => 'musica',
        'accent' => 'music',
        'accent_hex' => '#C2410C',
        'connection' => 'music',
        'kinds' => [
            'track' => 'Canción',
            'production' => 'Producción',
            'plugin' => 'Plugin de audio',
        ],
        'subsections' => [
            'canciones' => ['label' => 'Canciones', 'source' => 'projects', 'kinds' => ['track']],
            'produccion' => ['label' => 'Producción', 'source' => 'projects', 'kinds' => ['production']],
            'plugins' => ['label' => 'Plugins', 'source' => 'projects', 'kinds' => ['plugin']],
        ],
    ],

    'dev' => [
        'label' => 'Desarrollo de software',
        'short_label' => 'Desarrollo',
        'tagline' => 'Aplicaciones web, herramientas y automatización.',
        'slug' => 'desarrollo',
        'accent' => 'dev',
        'accent_hex' => '#6D28D9',
        'connection' => 'dev',
        'kinds' => [
            'web_app' => 'Aplicación web',
            'tool' => 'Herramienta',
            'architecture' => 'Arquitectura',
            'experiment' => 'Experimento',
            'assistant' => 'Asistente',
        ],
        'subsections' => [
            'web' => ['label' => 'Web', 'source' => 'projects', 'kinds' => ['web_app']],
            'herramientas' => ['label' => 'Herramientas', 'source' => 'projects', 'kinds' => ['tool']],
            'arquitectura' => ['label' => 'Arquitectura', 'source' => 'projects', 'kinds' => ['architecture']],
            'automatizacion' => ['label' => 'Automatización', 'source' => 'projects', 'kinds' => ['experiment']],
            'asistente-publicacion' => ['label' => 'Asistente', 'source' => 'projects', 'kinds' => ['assistant']],
        ],
    ],

    'politics' => [
        'label' => 'Ciencia Política',
        'short_label' => 'Ciencia Política',
        'tagline' => 'Investigación, políticas públicas y tecnología.',
        'slug' => 'ciencia-politica',
        'accent' => 'politics',
        'accent_hex' => '#1D4ED8',
        'connection' => 'politics',
        'kinds' => [
            'report' => 'Informe',
            'essay' => 'Ensayo',
            'article' => 'Artículo',
            'policy_project' => 'Proyecto de políticas',
            'research_line' => 'Línea de investigación',
        ],
        'subsections' => [
            'informes' => ['label' => 'Informes', 'source' => 'writings', 'kinds' => ['report']],
            'ensayos' => ['label' => 'Ensayos', 'source' => 'writings', 'kinds' => ['essay', 'article']],
            'lineas' => ['label' => 'Líneas', 'source' => 'projects', 'kinds' => ['research_line']],
        ],
    ],

];
