<?php

namespace Database\Seeders;

use App\Models\Dev\Profile;
use App\Models\Dev\Project;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DevSeeder extends Seeder
{
    public function run(): void
    {
        $profile = Profile::query()->firstOrNew([]);
        $profile->fill([
            'headline' => 'Software web, herramientas propias y automatización.',
            'summary' => 'Construyo aplicaciones y herramientas con Laravel y PostgreSQL, con foco en arquitectura simple y procesos que se puedan mantener.',
        ])->save();

        $profile->blocks()->delete();

        $blocks = [
            [
                'kicker' => 'ENFOQUE',
                'title' => 'Sistemas simples que aguantan',
                'body' => "Prefiero una arquitectura que se entienda leyendo el código antes que una capa de abstracción por cada idea.\n\nModelo claro, límites explícitos y la menor cantidad de piezas móviles posible.",
            ],
            [
                'kicker' => 'STACK',
                'title' => 'Laravel, PostgreSQL y automatización',
                'body' => "Backend con **Laravel** y **PostgreSQL**, frontend con Livewire y Tailwind cuando hace falta interacción.\n\nScripts y automatizaciones para tareas repetitivas, integraciones y experimentos con modelos de lenguaje.",
            ],
            [
                'kicker' => 'HERRAMIENTAS',
                'title' => 'Lo que construyo',
                'body' => 'Aplicaciones web de gestión, plugins y herramientas de línea de comandos. También experimentos de automatización e inteligencia artificial, siempre como proyectos separados de este portfolio.',
            ],
        ];

        foreach ($blocks as $index => $block) {
            $profile->blocks()->create([...$block, 'sort_order' => $index]);
        }

        $projects = [
            [
                'kind' => 'web_app',
                'title' => 'Sistema de gestión de expedientes',
                'slug' => 'sistema-de-gestion-de-expedientes',
                'summary' => 'Aplicación web para registrar, asignar y seguir expedientes administrativos con trazabilidad completa.',
                'body' => "## Contexto\n\nUna organización necesitaba dejar de depender de planillas dispersas para gestionar sus expedientes.\n\n## Arquitectura\n\nLaravel, PostgreSQL y Livewire. Cada cambio de estado queda auditado y los permisos se resuelven por rol y área.",
                'year' => 2026,
                'role' => 'Arquitectura y desarrollo backend',
                'is_featured' => true,
                'sort_order' => 1,
                'published_at' => Carbon::parse('2026-10-05'),
            ],
            [
                'kind' => 'tool',
                'title' => 'Kit de herramientas de línea de comandos',
                'slug' => 'kit-de-herramientas-cli',
                'summary' => 'Conjunto de comandos para automatizar respaldos, despliegues y tareas repetitivas en servidores Linux.',
                'body' => "## Qué resuelve\n\nTareas que antes se hacían a mano y en horarios incómodos: respaldos verificados, limpieza de temporales y despliegues con chequeo previo.\n\n## Enfoque\n\nComandos chicos, con salida legible y código de error útil para encadenarlos en cron o CI.",
                'year' => 2025,
                'role' => 'Desarrollo y documentación',
                'is_featured' => true,
                'sort_order' => 2,
                'published_at' => Carbon::parse('2025-11-22'),
            ],
            [
                'kind' => 'architecture',
                'title' => 'Notas sobre arquitectura modular',
                'slug' => 'notas-sobre-arquitectura-modular',
                'summary' => 'Apuntes de trabajo sobre límites de módulos, dependencias entre capas y migraciones sin dolor.',
                'body' => "## Idea central\n\nUn módulo se define por lo que oculta, no por la carpeta donde vive. Estas notas registran decisiones tomadas en proyectos reales y lo que aprendí al revisarlas.",
                'year' => 2026,
                'role' => 'Autor',
                'is_featured' => false,
                'sort_order' => 3,
                'published_at' => Carbon::parse('2026-07-14'),
            ],
        ];

        foreach ($projects as $project) {
            Project::query()->updateOrCreate(['slug' => $project['slug']], $project);
        }
    }
}
