<?php

return [

    'music' => [
        'slug' => 'musica',
        'accent' => 'music',
        'accent_hex' => '#C2410C',
        'connection' => 'music',
        'kinds' => ['track', 'production', 'plugin'],
        'topics' => ['produccion', 'grabacion', 'mezcla', 'plugins', 'teoria-musical'],
        'subsections' => [
            'canciones' => ['source' => 'projects', 'kinds' => ['track']],
            'produccion' => ['source' => 'projects', 'kinds' => ['production']],
            'plugins' => ['source' => 'projects', 'kinds' => ['plugin']],
            'blog' => ['source' => 'posts', 'kinds' => []],
        ],
    ],

    'dev' => [
        'slug' => 'desarrollo',
        'accent' => 'dev',
        'accent_hex' => '#6D28D9',
        'connection' => 'dev',
        'kinds' => ['web_app', 'tool', 'architecture', 'experiment', 'assistant'],
        'topics' => ['programacion', 'ia', 'ciberseguridad', 'devops', 'arquitectura'],
        'subsections' => [
            'web' => ['source' => 'projects', 'kinds' => ['web_app']],
            'herramientas' => ['source' => 'projects', 'kinds' => ['tool']],
            'arquitectura' => ['source' => 'projects', 'kinds' => ['architecture']],
            'automatizacion' => ['source' => 'projects', 'kinds' => ['experiment']],
            'asistente-publicacion' => ['source' => 'projects', 'kinds' => ['assistant']],
            'blog' => ['source' => 'posts', 'kinds' => []],
        ],
    ],

    'politics' => [
        'slug' => 'ciencia-politica',
        'accent' => 'politics',
        'accent_hex' => '#1D4ED8',
        'connection' => 'politics',
        'kinds' => ['report', 'essay', 'article', 'policy_project', 'research_line'],
        'topics' => ['teoria-politica', 'politicas-publicas', 'tecnologia', 'ia'],
        'subsections' => [
            'informes' => ['source' => 'writings', 'kinds' => ['report']],
            'ensayos' => ['source' => 'writings', 'kinds' => ['essay', 'article']],
            'lineas' => ['source' => 'projects', 'kinds' => ['research_line']],
            'blog' => ['source' => 'posts', 'kinds' => []],
        ],
    ],

];
