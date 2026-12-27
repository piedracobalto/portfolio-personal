<?php

return [

    'music' => [
        'label' => 'Música y producción',
        'short_label' => 'Música',
        'tagline' => 'Canciones, producción y plugins de audio.',
        'footer' => [
            'heading' => 'Hablemos de música.',
            'text' => '¿Tenés una canción, un EP o una mezcla en marcha? Escribime para coordinar producción, grabación, mezcla o desarrollo de plugins de audio.',
            'tagline' => 'Música y producción: canciones, grabación, mezcla y plugins de audio.',
        ],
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
        'footer' => [
            'heading' => 'Hablemos de software.',
            'text' => '¿Tenés una aplicación, una herramienta o un proceso para automatizar? Escribime y vemos por dónde empezar.',
            'tagline' => 'Desarrollo de software: aplicaciones web, herramientas y automatización.',
        ],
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
        'footer' => [
            'heading' => 'Hablemos de política.',
            'text' => '¿Buscás colaborar en una investigación, un informe o un análisis de políticas públicas? Escribime.',
            'tagline' => 'Ciencia Política: investigación, políticas públicas, tecnología e inteligencia artificial.',
        ],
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
