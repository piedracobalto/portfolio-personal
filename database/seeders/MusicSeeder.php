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
            'headline' => 'Música, grabación y producción en Reaper.',
            'summary' => 'Canciones propias, producciones para otros artistas y plugins de audio: del primer take a la mezcla final.',
        ])->save();

        $profile->blocks()->delete();

        $blocks = [
            [
                'kicker' => 'TRAYECTORIA',
                'title' => 'Del cuarto de estudio al disco',
                'body' => "Trabajo la música como **músico y productor**: compongo, grabo, mezclo y mastérico, y acompaño a otros artistas en cada etapa de una producción.\n\nEl estudio es una herramienta más del oficio, no una vitrina.",
            ],
            [
                'kicker' => 'PROCESO',
                'title' => 'Reaper como centro de todo',
                'body' => "Grabación, edición, mezcla y master salen de la misma sesión. Prefiero pocas tomas bien elegidas antes que capas infinitas.\n\nCada proyecto arranca por la señal y el arreglo; el procesamiento viene después.",
            ],
            [
                'kicker' => 'HERRAMIENTAS',
                'title' => 'Plugins propios',
                'body' => 'Cuando una necesidad del estudio no tiene una herramienta que me convenza, la construyo: plugins de audio, presets y plantillas de sesión pensadas para Reaper.',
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
                'is_featured' => true,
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
                'is_featured' => true,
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
                'is_featured' => false,
                'sort_order' => 3,
                'published_at' => Carbon::parse('2026-06-02'),
            ],
        ];

        foreach ($projects as $project) {
            Project::query()->updateOrCreate(['slug' => $project['slug']], $project);
        }
    }
}
