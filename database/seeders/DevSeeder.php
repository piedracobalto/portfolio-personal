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
            'headline' => 'Desarrollador Backend, DevOps e IA.',
            'summary' => 'Desarrollador Backend, DevOps e IA con experiencia en creación y mantenimiento de módulos críticos para un organismo público. Docente universitario en UADE.',
        ])->save();

        $profile->blocks()->delete();

        $blocks = [
            [
                'kicker' => 'PERFIL',
                'title' => 'Backend, DevOps e IA',
                'body' => "Desarrollador Backend, DevOps e IA con experiencia en la creación y mantenimiento de módulos críticos para un organismo público.\n\nSólida base en Python, PHP, Laravel, Django, SQL y Linux, con conocimientos prácticos de DevOps (Docker, Vagrant, Ansible, Puppet, Jenkins, Git, CI/CD) y flujos de ingeniería asistida por IA (OpenCode, OpenCode Go, Hermes, ChatGPT, Claude, Herdr, Harness).\n\nOrientado a la automatización, la integridad de datos, la seguridad y el cumplimiento normativo.",
            ],
            [
                'kicker' => 'EXPERIENCIA',
                'title' => 'Backend, docencia y gestión pública',
                'body' => "- **Desarrollador Backend · Auditoría General de la Ciudad de Buenos Aires** (05/2022 – presente): creación y mantenimiento del sitio web oficial y de la aplicación web de gestión interna con PHP, Laravel, Linux Ubuntu, Microsoft SQL Server, Tailwind, Livewire, Alpine.js y Jetstream. Mantenimiento de la gestión interna con PHP, Bootstrap y JavaScript vanilla.\n- **Desarrollador Backend · Autónomo** (03/2021 – presente): proyectos backend basados en Django, integrando bases de datos relacionales y no relacionales.\n- **Docente Universitario · UADE** (08/2023 – presente): Taller de Programación 1 con Python y Análisis y Diseño Orientado a Objetos (SOLID, GRASP, Clean Code, patrones de diseño, UML, Java).",
            ],
            [
                'kicker' => 'DOCENCIA',
                'title' => 'Enseñar para construir mejor',
                'body' => "Docente Universitario en UADE desde 2023.\n\nLa docencia me dio herramientas concretas para el trabajo backend: **planificar** antes de construir, **escuchar** lo que realmente necesita quien plantea un problema y **explicar** ideas técnicas complejas con claridad, tanto en código y documentación como frente a equipos no técnicos.",
            ],
            [
                'kicker' => 'FORMACIÓN',
                'title' => 'Sistemas y certificaciones',
                'body' => "- **Tecnicatura Superior en Analista de Sistemas Informática** · Instituto Raúl Scalabrini Ortiz (IRSO), 2021–2023.\n- **DevOps Tools Engineer** · UTN-FRD (marzo 2027; preparación LPI 701).\n- **Programa Internacional de Capacitación Docente** · Arizona State University, diciembre 2023.\n- **Python – Django Backend** · Agencia de Habilidades para el Futuro, diciembre 2021.\n- **Programación Web Full Stack** · MindHub LA, diciembre 2021.\n- **Certificado de Formación Profesional** · Ministerio de Educación, noviembre 2021.",
            ],
            [
                'kicker' => 'STACK',
                'title' => 'Backend, DevOps e ingeniería de IA',
                'body' => "- **Backend:** PHP, Laravel, Livewire, Jetstream, Python, Django, MSSQL, SQL, APIs REST, Linux, arquitectura de software, integridad de datos.\n- **DevOps:** Docker, Vagrant, Ansible, Puppet, Jenkins, Git, CI/CD, gestión de configuración, infraestructura como código, monitoreo, shell scripting, administración Linux.\n- **Ingeniería de IA y automatización:** OpenCode, OpenCode Go, Hermes, ChatGPT, Claude, Herdr, Harness, prompt engineering, desarrollo asistido por IA, integración de LLM, flujos agénticos, MCP.\n- **Frontend:** HTML, CSS, Tailwind, JavaScript, Alpine.js.",
            ],
            [
                'kicker' => 'IDIOMAS',
                'title' => null,
                'body' => 'Español (nativo) · Inglés (B2).',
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
                'sort_order' => 3,
                'published_at' => Carbon::parse('2026-07-14'),
            ],
        ];

        foreach ($projects as $project) {
            Project::query()->updateOrCreate(['slug' => $project['slug']], $project);
        }
    }
}
