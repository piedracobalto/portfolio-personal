<?php

namespace Database\Seeders;

use App\Enums\Section;
use App\Models\Dev\Post;
use App\Models\Dev\Profile;
use App\Models\Dev\Project;
use Database\Seeders\Concerns\SeedsSectionTaxonomy;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Lang;

class DevSeeder extends Seeder
{
    use SeedsSectionTaxonomy;

    public function run(): void
    {
        $this->seedTaxonomy(Section::Dev);

        $profile = Profile::query()->firstOrNew([]);
        $profile->fill([
            'headline' => 'Desarrollador Backend, DevOps e IA.',
            'headline_en' => 'Backend, DevOps and AI Developer.',
            'summary' => 'Desarrollador Backend, DevOps e IA con experiencia en creación y mantenimiento de módulos críticos para un organismo público. Docente universitario en UADE.',
            'summary_en' => 'Backend, DevOps and AI Developer with experience building and maintaining critical modules for a public organization. University lecturer at UADE.',
            ...$this->footer(),
        ])->save();

        $profile->blocks()->delete();

        $blocks = [
            [
                'kicker' => 'PERFIL',
                'kicker_en' => 'PROFILE',
                'title' => 'Backend, DevOps e IA',
                'title_en' => 'Backend, DevOps and AI',
                'body' => "Desarrollador Backend, DevOps e IA con experiencia en la creación y mantenimiento de módulos críticos para un organismo público.\n\nSólida base en Python, PHP, Laravel, Django, SQL y Linux, con conocimientos prácticos de DevOps (Docker, Vagrant, Ansible, Puppet, Jenkins, Git, CI/CD) y flujos de ingeniería asistida por IA (OpenCode, OpenCode Go, Hermes, ChatGPT, Claude, Herdr, Harness).\n\nOrientado a la automatización, la integridad de datos, la seguridad y el cumplimiento normativo.",
                'body_en' => "Backend, DevOps and AI Developer with experience building and maintaining critical modules for a public organization.\n\nStrong background in Python, PHP, Laravel, Django, SQL and Linux, with practical DevOps knowledge (Docker, Vagrant, Ansible, Puppet, Jenkins, Git, CI/CD) and AI-assisted engineering workflows (OpenCode, OpenCode Go, Hermes, ChatGPT, Claude, Herdr, Harness).\n\nFocused on automation, data integrity, security and regulatory compliance.",
            ],
            [
                'kicker' => 'EXPERIENCIA',
                'kicker_en' => 'EXPERIENCE',
                'title' => 'Backend, docencia y gestión pública',
                'title_en' => 'Backend, teaching and public management',
                'body' => "- **Desarrollador Backend · Auditoría General de la Ciudad de Buenos Aires** (05/2022 – presente): creación y mantenimiento del sitio web oficial y de la aplicación web de gestión interna con PHP, Laravel, Linux Ubuntu, Microsoft SQL Server, Tailwind, Livewire, Alpine.js y Jetstream. Mantenimiento de la gestión interna con PHP, Bootstrap y JavaScript vanilla.\n- **Desarrollador Backend · Autónomo** (03/2021 – presente): proyectos backend basados en Django, integrando bases de datos relacionales y no relacionales.\n- **Docente Universitario · UADE** (08/2023 – presente): Taller de Programación 1 con Python y Análisis y Diseño Orientado a Objetos (SOLID, GRASP, Clean Code, patrones de diseño, UML, Java).",
                'body_en' => "- **Backend Developer · Auditoría General de la Ciudad de Buenos Aires** (05/2022 – present): creation and maintenance of the official website and the internal management web application with PHP, Laravel, Linux Ubuntu, Microsoft SQL Server, Tailwind, Livewire, Alpine.js and Jetstream. Maintenance of the internal management system with PHP, Bootstrap and vanilla JavaScript.\n- **Backend Developer · Freelance** (03/2021 – present): Django-based backend projects integrating relational and non-relational databases.\n- **University Lecturer · UADE** (08/2023 – present): Programming Workshop 1 with Python and Object-Oriented Analysis and Design (SOLID, GRASP, Clean Code, design patterns, UML, Java).",
            ],
            [
                'kicker' => 'DOCENCIA',
                'kicker_en' => 'TEACHING',
                'title' => 'Enseñar para construir mejor',
                'title_en' => 'Teaching to build better',
                'body' => "Docente Universitario en UADE desde 2023.\n\nLa docencia me dio herramientas concretas para el trabajo backend: **planificar** antes de construir, **escuchar** lo que realmente necesita quien plantea un problema y **explicar** ideas técnicas complejas con claridad, tanto en código y documentación como frente a equipos no técnicos.",
                'body_en' => "University lecturer at UADE since 2023.\n\nTeaching gave me concrete tools for backend work: **planning** before building, **listening** to what the person posing a problem really needs and **explaining** complex technical ideas clearly, both in code and documentation and to non-technical teams.",
            ],
            [
                'kicker' => 'FORMACIÓN',
                'kicker_en' => 'EDUCATION',
                'title' => 'Sistemas y certificaciones',
                'title_en' => 'Systems and certifications',
                'body' => "- **Tecnicatura Superior en Analista de Sistemas Informática** · Instituto Raúl Scalabrini Ortiz (IRSO), 2021–2023.\n- **DevOps Tools Engineer** · UTN-FRD (marzo 2027; preparación LPI 701).\n- **Programa Internacional de Capacitación Docente** · Arizona State University, diciembre 2023.\n- **Python – Django Backend** · Agencia de Habilidades para el Futuro, diciembre 2021.\n- **Programación Web Full Stack** · MindHub LA, diciembre 2021.\n- **Certificado de Formación Profesional** · Ministerio de Educación, noviembre 2021.",
                'body_en' => "- **Higher Technician in Computer Systems Analysis** · Instituto Raúl Scalabrini Ortiz (IRSO), 2021–2023.\n- **DevOps Tools Engineer** · UTN-FRD (March 2027; LPI 701 preparation).\n- **International Teacher Training Program** · Arizona State University, December 2023.\n- **Python – Django Backend** · Agencia de Habilidades para el Futuro, December 2021.\n- **Full Stack Web Programming** · MindHub LA, December 2021.\n- **Professional Training Certificate** · Ministry of Education, November 2021.",
            ],
            [
                'kicker' => 'STACK',
                'kicker_en' => 'STACK',
                'title' => 'Backend, DevOps e ingeniería de IA',
                'title_en' => 'Backend, DevOps and AI engineering',
                'body' => "- **Backend:** PHP, Laravel, Livewire, Jetstream, Python, Django, MSSQL, SQL, APIs REST, Linux, arquitectura de software, integridad de datos.\n- **DevOps:** Docker, Vagrant, Ansible, Puppet, Jenkins, Git, CI/CD, gestión de configuración, infraestructura como código, monitoreo, shell scripting, administración Linux.\n- **Ingeniería de IA y automatización:** OpenCode, OpenCode Go, Hermes, ChatGPT, Claude, Herdr, Harness, prompt engineering, desarrollo asistido por IA, integración de LLM, flujos agénticos, MCP.\n- **Frontend:** HTML, CSS, Tailwind, JavaScript, Alpine.js.",
                'body_en' => "- **Backend:** PHP, Laravel, Livewire, Jetstream, Python, Django, MSSQL, SQL, REST APIs, Linux, software architecture, data integrity.\n- **DevOps:** Docker, Vagrant, Ansible, Puppet, Jenkins, Git, CI/CD, configuration management, infrastructure as code, monitoring, shell scripting, Linux administration.\n- **AI engineering and automation:** OpenCode, OpenCode Go, Hermes, ChatGPT, Claude, Herdr, Harness, prompt engineering, AI-assisted development, LLM integration, agentic workflows, MCP.\n- **Frontend:** HTML, CSS, Tailwind, JavaScript, Alpine.js.",
            ],
            [
                'kicker' => 'IDIOMAS',
                'kicker_en' => 'LANGUAGES',
                'title' => null,
                'title_en' => null,
                'body' => 'Español (nativo) · Inglés (B2).',
                'body_en' => 'Spanish (native) · English (B2).',
            ],
        ];

        foreach ($blocks as $index => $block) {
            $profile->blocks()->create([...$block, 'sort_order' => $index]);
        }

        $projects = [
            [
                'kind' => 'web_app',
                'title' => 'Sistema de gestión de expedientes',
                'title_en' => 'Case management system',
                'slug' => 'sistema-de-gestion-de-expedientes',
                'summary' => 'Aplicación web para registrar, asignar y seguir expedientes administrativos con trazabilidad completa.',
                'summary_en' => 'Web application to register, assign and track administrative cases with full traceability.',
                'body' => "## Contexto\n\nUna organización necesitaba dejar de depender de planillas dispersas para gestionar sus expedientes.\n\n## Arquitectura\n\nLaravel, PostgreSQL y Livewire. Cada cambio de estado queda auditado y los permisos se resuelven por rol y área.",
                'body_en' => "## Context\n\nAn organization needed to stop relying on scattered spreadsheets to manage its cases.\n\n## Architecture\n\nLaravel, PostgreSQL and Livewire. Every status change is audited and permissions are resolved by role and area.",
                'year' => 2026,
                'role' => 'Arquitectura y desarrollo backend',
                'role_en' => 'Architecture and backend development',
                'sort_order' => 1,
                'published_at' => Carbon::parse('2026-10-05'),
            ],
            [
                'kind' => 'tool',
                'title' => 'Kit de herramientas de línea de comandos',
                'title_en' => 'Command-line tools kit',
                'slug' => 'kit-de-herramientas-cli',
                'summary' => 'Conjunto de comandos para automatizar respaldos, despliegues y tareas repetitivas en servidores Linux.',
                'summary_en' => 'Set of commands to automate backups, deployments and repetitive tasks on Linux servers.',
                'body' => "## Qué resuelve\n\nTareas que antes se hacían a mano y en horarios incómodos: respaldos verificados, limpieza de temporales y despliegues con chequeo previo.\n\n## Enfoque\n\nComandos chicos, con salida legible y código de error útil para encadenarlos en cron o CI.",
                'body_en' => "## What it solves\n\nTasks that used to be done by hand at awkward hours: verified backups, temporary file cleanup and deployments with a pre-check.\n\n## Approach\n\nSmall commands with readable output and useful exit codes to chain them in cron or CI.",
                'year' => 2025,
                'role' => 'Desarrollo y documentación',
                'role_en' => 'Development and documentation',
                'sort_order' => 2,
                'published_at' => Carbon::parse('2025-11-22'),
            ],
            [
                'kind' => 'architecture',
                'title' => 'Notas sobre arquitectura modular',
                'title_en' => 'Notes on modular architecture',
                'slug' => 'notas-sobre-arquitectura-modular',
                'summary' => 'Apuntes de trabajo sobre límites de módulos, dependencias entre capas y migraciones sin dolor.',
                'summary_en' => 'Working notes on module boundaries, dependencies between layers and painless migrations.',
                'body' => "## Idea central\n\nUn módulo se define por lo que oculta, no por la carpeta donde vive. Estas notas registran decisiones tomadas en proyectos reales y lo que aprendí al revisarlas.",
                'body_en' => "## Core idea\n\nA module is defined by what it hides, not by the folder it lives in. These notes record decisions made in real projects and what I learned when reviewing them.",
                'year' => 2026,
                'role' => 'Autor',
                'role_en' => 'Author',
                'sort_order' => 3,
                'published_at' => Carbon::parse('2026-07-14'),
            ],
        ];

        foreach ($projects as $project) {
            Project::query()->updateOrCreate(['slug' => $project['slug']], $project);
        }

        $posts = [
            [
                'topic' => 'programacion',
                'title' => 'Laravel sin magia: límites claros entre capas',
                'title_en' => 'Laravel without magic: clear boundaries between layers',
                'slug' => 'laravel-sin-magia-limites-claros-entre-capas',
                'summary' => 'Cómo separar controladores, acciones y modelos sin convertir el proyecto en una colección de carpetas.',
                'summary_en' => 'How to separate controllers, actions and models without turning the project into a collection of folders.',
                'body' => "## El problema de las capas decorativas\n\nUna capa que solo reenvía llamadas agrega ruido. La pregunta útil no es cuántas capas tiene una aplicación sino qué responsabilidad concreta oculta cada una.\n\n## Tres límites que sostienen el código\n\n- **Controlador:** traduce HTTP a una intención del dominio y devuelve una respuesta.\n- **Acción o caso de uso:** ejecuta una operación completa dentro de una transacción.\n- **Modelo:** protege invariantes y relaciones; no conoce la sesión ni la petición.\n\n## Señales de alerta\n\nSi una prueba necesita levantar media aplicación para verificar una regla de negocio, la regla vive en el lugar equivocado. Moverla a una acción pequeña suele simplificar todo lo demás.",
                'body_en' => "## The problem with decorative layers\n\nA layer that only forwards calls adds noise. The useful question is not how many layers an application has, but which concrete responsibility each one hides.\n\n## Three boundaries that hold code together\n\n- **Controller:** translates HTTP into a domain intention and returns a response.\n- **Action or use case:** runs one complete operation inside a transaction.\n- **Model:** protects invariants and relationships; it knows nothing about the session or the request.\n\n## Warning signs\n\nIf a test needs to boot half the application to verify a business rule, the rule lives in the wrong place. Moving it to a small action usually simplifies everything else.",
                'sort_order' => 1,
                'published_at' => Carbon::parse('2026-12-18'),
            ],
            [
                'topic' => 'ia',
                'title' => 'Agentes de IA en el trabajo diario: qué delegar y qué no',
                'title_en' => 'AI agents in daily work: what to delegate and what not to',
                'slug' => 'agentes-de-ia-que-delegar-y-que-no',
                'summary' => 'Automatizar tareas repetitivas con criterio: contexto explícito, revisión humana y límites claros.',
                'summary_en' => 'Automating repetitive tasks with judgement: explicit context, human review and clear limits.',
                'body' => "## Dónde suman\n\nLos agentes rinden mejor en tareas acotadas y verificables: generar borradores, ordenar documentación, proponer pruebas o explorar una API desconocida.\n\n## Dónde no\n\nNo conviene delegar decisiones de arquitectura, cambios irreversibles en producción ni nada cuyo resultado no sepamos revisar. Si no podemos explicar cómo validar la salida, todavía no es una tarea para delegar.\n\n## Una regla simple\n\nContexto explícito, cambios pequeños y revisión humana antes de integrar. La velocidad solo sirve si el resultado se puede mantener.",
                'body_en' => "## Where they help\n\nAgents do best on bounded, verifiable tasks: drafting, tidying documentation, proposing tests or exploring an unfamiliar API.\n\n## Where they don't\n\nAvoid delegating architecture decisions, irreversible production changes or anything whose result we cannot review. If we cannot explain how to validate the output, it is not a task to delegate yet.\n\n## A simple rule\n\nExplicit context, small changes and human review before merging. Speed only helps if the result can be maintained.",
                'sort_order' => 2,
                'published_at' => Carbon::parse('2026-12-04'),
            ],
            [
                'topic' => 'ciberseguridad',
                'title' => 'Checklist de seguridad para una aplicación Laravel en producción',
                'title_en' => 'Security checklist for a Laravel application in production',
                'slug' => 'checklist-de-seguridad-para-laravel-en-produccion',
                'summary' => 'Controles básicos que conviene revisar antes de abrir una aplicación al público.',
                'summary_en' => 'Basic controls worth reviewing before opening an application to the public.',
                'body' => "## Antes de exponer\n\n- Forzar HTTPS y cookies `Secure`, `HttpOnly` y `SameSite`.\n- `APP_DEBUG=false` y credenciales fuera del repositorio.\n- Consultas siempre con Eloquent o bindings; nunca concatenar entrada del usuario.\n\n## Autorización y validación\n\nCada ruta de escritura necesita una política explícita. Validar en el borde no reemplaza verificar permisos, y los errores de validación no deben filtrar detalles internos.\n\n## Mantenimiento\n\nDependencias actualizadas, respaldos probados y registros revisados. La seguridad es una rutina, no una configuración única.",
                'body_en' => "## Before exposing it\n\n- Force HTTPS and use `Secure`, `HttpOnly` and `SameSite` cookies.\n- `APP_DEBUG=false` and credentials outside the repository.\n- Always query through Eloquent or bindings; never concatenate user input.\n\n## Authorization and validation\n\nEvery write route needs an explicit policy. Validating at the edge does not replace checking permissions, and validation errors should not leak internal details.\n\n## Maintenance\n\nUpdated dependencies, tested backups and reviewed logs. Security is a routine, not a one-time setting.",
                'sort_order' => 3,
                'published_at' => Carbon::parse('2026-11-20'),
            ],
        ];

        foreach ($posts as $post) {
            Post::query()->updateOrCreate(['slug' => $post['slug']], $post);
        }
    }

    /**
     * @return array<string, string>
     */
    private function footer(): array
    {
        return [
            'footer_heading' => Lang::get('sections.dev.footer.heading', [], 'es'),
            'footer_heading_en' => Lang::get('sections.dev.footer.heading', [], 'en'),
            'footer_text' => Lang::get('sections.dev.footer.text', [], 'es'),
            'footer_text_en' => Lang::get('sections.dev.footer.text', [], 'en'),
            'footer_tagline' => Lang::get('sections.dev.footer.tagline', [], 'es'),
            'footer_tagline_en' => Lang::get('sections.dev.footer.tagline', [], 'en'),
            'contact_email' => 'pcg.4433@gmail.com',
            'contact_github_url' => 'https://github.com/piedracobalto',
            'contact_linkedin_url' => 'https://www.linkedin.com/in/pedro-cuomo-ghio',
        ];
    }
}
