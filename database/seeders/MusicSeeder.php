<?php

namespace Database\Seeders;

use App\Models\Music\Profile;
use App\Models\Music\Project;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class MusicSeeder extends Seeder
{
    public function run(): void
    {
        $profile = Profile::query()->firstOrNew([]);
        $profile->fill([
            'headline' => 'Música, grabación y producción.',
            'summary' => 'Canciones propias, producciones para otros artistas y plugins de audio: de la primera idea al máster.',
        ])->save();

        $profile->blocks()->delete();

        $blocks = [
            [
                'kicker' => 'TRAYECTORIA',
                'title' => 'De la idea a poder escucharlo',
                'body' => "Trabajo la música como **músico y productor**: compongo, grabo, mezclo y masterizo, y acompaño a otros artistas en cada etapa de una producción.\n\nTodas las etapas son igual de importantes para hacer una obra musical.",
            ],
            [
                'kicker' => 'PROCESO',
                'title' => 'La escucha',
                'body' => "Grabación, edición, mezcla y masterización al servicio de la obra musical y del artista.\n\nCada proyecto tiene sus características únicas que deben ser analizadas para luego materializarlas.",
            ],
            [
                'kicker' => 'HERRAMIENTAS',
                'title' => 'Desarrollo personalizado de plugins',
                'body' => 'Desarrollo plugins de audio a medida según la necesidad de cada persona: herramientas pensadas para su flujo de trabajo y para resolver problemas concretos de producción musical.',
            ],
            [
                'kicker' => 'FORMACIÓN',
                'title' => 'Producción musical y composición',
                'body' => "- **Profesorado Superior en Producción Musical** · Conservatorio Superior de Música de la Ciudad de Buenos Aires «Astor Piazzolla», 2021–2024.\n- **Tecnicatura Superior en Producción Musical** · Conservatorio Superior de Música de la Ciudad de Buenos Aires «Astor Piazzolla», 2021–2024.\n- **Profesorado Superior en Composición** · Conservatorio Superior de Música Manuel de Falla, 2017–2024.",
            ],
            [
                'kicker' => 'DOCENCIA',
                'title' => 'Docencia de música',
                'body' => "Docente de Música en organismos escolares públicos de la Ciudad de Buenos Aires (2017–2022): nivel inicial, primaria, secundaria y superior.\n\nLa docencia atraviesa mi forma de producir: **planificar** cada etapa del proceso, **escuchar** con atención lo que la obra y el artista necesitan, y **explicar** cada decisión musical con claridad para que la producción se entienda y se comparta.",
            ],
        ];

        foreach ($blocks as $index => $block) {
            $profile->blocks()->create([...$block, 'sort_order' => $index]);
        }

        $projects = [
            [
                'kind' => 'track',
                'title' => 'Luz de invierno',
                'slug' => 'luz-de-invierno',
                'summary' => 'Canción de cámara grabada en una sola sesión: voz, guitarra y un sintetizador modular.',
                'body' => "## Proceso\n\nGrabada en toma única con dos micrófonos sobre la voz y un par estéreo para la guitarra. El sintetizador se sumó después, sin cuantizar.\n\n## Mezcla\n\nMezcla en Reaper con corrección mínima: lo que suena es lo que se tocó.",
                'year' => 2026,
                'role' => 'Composición, grabación, mezcla y master',
                'sort_order' => 1,
                'published_at' => Carbon::parse('2026-11-10'),
            ],
            [
                'kind' => 'production',
                'title' => 'Cuaderno de campo',
                'slug' => 'cuaderno-de-campo',
                'summary' => 'EP de cinco temas producido íntegramente en Reaper para un trío de folk experimental.',
                'body' => "## Producción\n\nCinco temas, cinco días de grabación y una regla: nada que no pueda tocarse en vivo.\n\n## Resultado\n\nUn EP que conserva el ruido de la sala y la respiración entre frases.",
                'year' => 2025,
                'role' => 'Producción musical y mezcla',
                'sort_order' => 2,
                'published_at' => Carbon::parse('2025-09-18'),
            ],
            [
                'kind' => 'plugin',
                'title' => 'Saturador de cinta S-01',
                'slug' => 'saturador-de-cinta-s-01',
                'summary' => 'Plugin de saturación suave con compensación de ganancia y control de énfasis en altos.',
                'body' => "## Desarrollo\n\nPlugin de audio desarrollado para uso propio en Reaper. Modela la compresión natural de la cinta sin ensuciar el bajo.\n\n## Documentación\n\nIncluye manual de uso y ajustes de fábrica para voz, batería y bus de mezcla.",
                'year' => 2026,
                'role' => 'Desarrollo DSP y diseño de interfaz',
                'sort_order' => 3,
                'published_at' => Carbon::parse('2026-06-02'),
            ],
        ];

        foreach ($projects as $project) {
            Project::query()->updateOrCreate(['slug' => $project['slug']], $project);
        }
    }
}
