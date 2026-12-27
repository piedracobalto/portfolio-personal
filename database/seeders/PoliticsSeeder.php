<?php

namespace Database\Seeders;

use App\Models\Politics\Profile;
use App\Models\Politics\Project;
use App\Models\Politics\Writing;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class PoliticsSeeder extends Seeder
{
    public function run(): void
    {
        $profile = Profile::query()->firstOrNew([]);
        $profile->fill([
            'headline' => 'Investigación en políticas públicas, tecnología e inteligencia artificial.',
            'summary' => 'Politólogo e investigador: analizo cómo el Estado adopta tecnología y cómo los agentes de IA cambian la investigación y la gestión pública.',
        ])->save();

        $profile->blocks()->delete();

        $blocks = [
            [
                'kicker' => 'FORMACIÓN',
                'title' => 'Ciencia política aplicada',
                'body' => "**Licenciatura en Ciencia Política** · Universidad de Buenos Aires (UBA), 2014–2018.\n\nFormación en ciencia política y políticas públicas, con experiencia en investigación aplicada a problemas concretos de gestión estatal.\n\nMe interesa el punto donde una decisión de diseño institucional se vuelve una práctica cotidiana.",
            ],
            [
                'kicker' => 'LÍNEAS',
                'title' => 'Tecnología, Estado e inteligencia artificial',
                'body' => "Investigo cómo el sector público incorpora tecnologías digitales e inteligencia artificial: capacidades estatales, compras, datos y rendición de cuentas.\n\nTambién estudio el uso de agentes de IA como herramienta metodológica en investigación social.",
            ],
            [
                'kicker' => 'DOCENCIA',
                'title' => 'Enseñar para investigar mejor',
                'body' => "Docente Universitario en UADE desde 2023.\n\nLa docencia me permite **planificar** investigaciones y exposiciones con método, **escuchar** posiciones y fuentes antes de concluir, y **explicar** ideas complejas de ciencia política con claridad para públicos diversos.",
            ],
            [
                'kicker' => 'MÉTODO',
                'title' => 'Investigación con agentes de IA',
                'body' => "Uso agentes de inteligencia artificial para revisión documental, sistematización de evidencia y análisis exploratorio, siempre con verificación humana y registro de fuentes.\n\nEl método se declara en cada trabajo.",
            ],
        ];

        foreach ($blocks as $index => $block) {
            $profile->blocks()->create([...$block, 'sort_order' => $index]);
        }

        $projects = [
            [
                'kind' => 'research_line',
                'title' => 'Gobierno digital y capacidad estatal',
                'slug' => 'gobierno-digital-y-capacidad-estatal',
                'summary' => 'Línea de investigación sobre cómo las áreas de gobierno incorporan tecnología y qué capacidades necesitan para sostenerla.',
                'body' => "## Pregunta\n\n¿Qué capacidades estatales se ponen en juego cuando un organismo adopta herramientas digitales?\n\n## Enfoque\n\nRevisión de literatura, análisis documental y estudios de caso en administraciones públicas.",
                'year' => 2026,
                'role' => 'Investigador',
                'sort_order' => 1,
                'published_at' => Carbon::parse('2026-08-20'),
            ],
            [
                'kind' => 'policy_project',
                'title' => 'Observatorio de compras públicas',
                'slug' => 'observatorio-de-compras-publicas',
                'summary' => 'Propuesta de tablero abierto para seguir licitaciones y detectar patrones de concentración de proveedores.',
                'body' => "## Problema\n\nLa información de compras públicas existe pero está dispersa y en formatos difíciles de cruzar.\n\n## Propuesta\n\nUn observatorio con datos abiertos, indicadores simples y alertas de concentración.",
                'year' => 2025,
                'role' => 'Diseño de investigación y análisis de datos',
                'sort_order' => 2,
                'published_at' => Carbon::parse('2025-12-03'),
            ],
            [
                'kind' => 'policy_project',
                'title' => 'Federalismo y datos abiertos',
                'slug' => 'federalismo-y-datos-abiertos',
                'summary' => 'Notas comparadas sobre cómo provincias y municipios publican datos y qué obstáculos enfrentan.',
                'body' => "## Objetivo\n\nComparar marcos normativos y prácticas de publicación de datos en distintos niveles de gobierno.\n\n## Estado\n\nDocumento de trabajo en revisión.",
                'year' => 2024,
                'role' => 'Autor',
                'sort_order' => 3,
                'published_at' => Carbon::parse('2024-10-11'),
            ],
        ];

        foreach ($projects as $project) {
            Project::query()->updateOrCreate(['slug' => $project['slug']], $project);
        }

        $writings = [
            [
                'kind' => 'report',
                'title' => 'Gobierno digital y capacidad estatal: informe de avance',
                'slug' => 'informe-gobierno-digital-y-capacidad-estatal',
                'summary' => 'Informe de investigación sobre las capacidades que necesitan los organismos públicos para sostener sus herramientas digitales.',
                'body' => "## Resumen ejecutivo\n\nEl informe revisa literatura y experiencias comparadas sobre gobierno digital y capacidad estatal.\n\n## Hallazgos preliminares\n\nLa adopción tecnológica sin capacidades internas de mantenimiento queda frágil frente a cambios de gestión.",
                'sort_order' => 1,
                'published_at' => Carbon::parse('2026-09-10'),
            ],
            [
                'kind' => 'essay',
                'title' => 'Agentes de IA en la investigación social: notas metodológicas',
                'slug' => 'agentes-de-ia-en-la-investigacion-social',
                'summary' => 'Ensayo sobre el uso declarado de agentes de inteligencia artificial para revisión documental y sistematización de evidencia.',
                'body' => "## Punto de partida\n\nLos agentes de IA pueden acelerar la revisión documental, pero exigen registro de fuentes y verificación humana.\n\n## Propuesta\n\nToda investigación debería declarar qué herramientas usó y cómo verificó sus resultados.",
                'sort_order' => 2,
                'published_at' => Carbon::parse('2026-05-22'),
            ],
        ];

        foreach ($writings as $writing) {
            Writing::query()->updateOrCreate(['slug' => $writing['slug']], $writing);
        }
    }
}
