<?php

namespace Database\Seeders;

use App\Enums\Section;
use App\Models\Politics\Post;
use App\Models\Politics\Profile;
use App\Models\Politics\Project;
use App\Models\Politics\Writing;
use Database\Seeders\Concerns\SeedsSectionTaxonomy;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Lang;

class PoliticsSeeder extends Seeder
{
    use SeedsSectionTaxonomy;

    public function run(): void
    {
        $this->seedTaxonomy(Section::Politics);

        $profile = Profile::query()->firstOrNew([]);
        $profile->fill([
            'headline' => 'Investigación en políticas públicas, tecnología e inteligencia artificial.',
            'headline_en' => 'Research in public policy, technology and artificial intelligence.',
            'summary' => 'Politólogo e investigador: analizo cómo el Estado adopta tecnología y cómo los agentes de IA cambian la investigación y la gestión pública.',
            'summary_en' => 'Political scientist and researcher: I analyse how the State adopts technology and how AI agents change research and public management.',
            ...$this->footer(),
        ])->save();

        $profile->blocks()->delete();

        $blocks = [
            [
                'kicker' => 'FORMACIÓN',
                'kicker_en' => 'EDUCATION',
                'title' => 'Ciencia política aplicada',
                'title_en' => 'Applied political science',
                'body' => "**Licenciatura en Ciencia Política** · Universidad de Buenos Aires (UBA), 2014–2018.\n\nFormación en ciencia política y políticas públicas, con experiencia en investigación aplicada a problemas concretos de gestión estatal.\n\nMe interesa el punto donde una decisión de diseño institucional se vuelve una práctica cotidiana.",
                'body_en' => "**Bachelor's Degree in Political Science** · Universidad de Buenos Aires (UBA), 2014–2018.\n\nTraining in political science and public policy, with experience in applied research on concrete public management problems.\n\nI am interested in the point where an institutional design decision becomes everyday practice.",
            ],
            [
                'kicker' => 'LÍNEAS',
                'kicker_en' => 'LINES',
                'title' => 'Tecnología, Estado e inteligencia artificial',
                'title_en' => 'Technology, the State and artificial intelligence',
                'body' => "Investigo cómo el sector público incorpora tecnologías digitales e inteligencia artificial: capacidades estatales, compras, datos y rendición de cuentas.\n\nTambién estudio el uso de agentes de IA como herramienta metodológica en investigación social.",
                'body_en' => "I research how the public sector incorporates digital technologies and artificial intelligence: state capacities, procurement, data and accountability.\n\nI also study the use of AI agents as a methodological tool in social research.",
            ],
            [
                'kicker' => 'DOCENCIA',
                'kicker_en' => 'TEACHING',
                'title' => 'Enseñar para investigar mejor',
                'title_en' => 'Teaching to research better',
                'body' => "Docente Universitario en UADE desde 2023.\n\nLa docencia me permite **planificar** investigaciones y exposiciones con método, **escuchar** posiciones y fuentes antes de concluir, y **explicar** ideas complejas de ciencia política con claridad para públicos diversos.",
                'body_en' => "University lecturer at UADE since 2023.\n\nTeaching allows me to **plan** research and presentations methodically, **listen** to positions and sources before concluding, and **explain** complex political science ideas clearly to diverse audiences.",
            ],
            [
                'kicker' => 'MÉTODO',
                'kicker_en' => 'METHOD',
                'title' => 'Investigación con agentes de IA',
                'title_en' => 'Research with AI agents',
                'body' => "Uso agentes de inteligencia artificial para revisión documental, sistematización de evidencia y análisis exploratorio, siempre con verificación humana y registro de fuentes.\n\nEl método se declara en cada trabajo.",
                'body_en' => "I use artificial intelligence agents for document review, evidence systematisation and exploratory analysis, always with human verification and source tracking.\n\nThe method is declared in every piece of work.",
            ],
        ];

        foreach ($blocks as $index => $block) {
            $profile->blocks()->create([...$block, 'sort_order' => $index]);
        }

        $projects = [
            [
                'kind' => 'research_line',
                'title' => 'Gobierno digital y capacidad estatal',
                'title_en' => 'Digital government and state capacity',
                'slug' => 'gobierno-digital-y-capacidad-estatal',
                'summary' => 'Línea de investigación sobre cómo las áreas de gobierno incorporan tecnología y qué capacidades necesitan para sostenerla.',
                'summary_en' => 'Research line on how government areas incorporate technology and what capacities they need to sustain it.',
                'body' => "## Pregunta\n\n¿Qué capacidades estatales se ponen en juego cuando un organismo adopta herramientas digitales?\n\n## Enfoque\n\nRevisión de literatura, análisis documental y estudios de caso en administraciones públicas.",
                'body_en' => "## Question\n\nWhat state capacities come into play when an agency adopts digital tools?\n\n## Approach\n\nLiterature review, document analysis and case studies in public administrations.",
                'year' => 2026,
                'role' => 'Investigador',
                'role_en' => 'Researcher',
                'sort_order' => 1,
                'published_at' => Carbon::parse('2026-08-20'),
            ],
            [
                'kind' => 'policy_project',
                'title' => 'Observatorio de compras públicas',
                'title_en' => 'Public procurement observatory',
                'slug' => 'observatorio-de-compras-publicas',
                'summary' => 'Propuesta de tablero abierto para seguir licitaciones y detectar patrones de concentración de proveedores.',
                'summary_en' => 'Proposal for an open dashboard to track tenders and detect supplier concentration patterns.',
                'body' => "## Problema\n\nLa información de compras públicas existe pero está dispersa y en formatos difíciles de cruzar.\n\n## Propuesta\n\nUn observatorio con datos abiertos, indicadores simples y alertas de concentración.",
                'body_en' => "## Problem\n\nPublic procurement information exists but is scattered and in formats that are hard to cross-reference.\n\n## Proposal\n\nAn observatory with open data, simple indicators and concentration alerts.",
                'year' => 2025,
                'role' => 'Diseño de investigación y análisis de datos',
                'role_en' => 'Research design and data analysis',
                'sort_order' => 2,
                'published_at' => Carbon::parse('2025-12-03'),
            ],
            [
                'kind' => 'policy_project',
                'title' => 'Federalismo y datos abiertos',
                'title_en' => 'Federalism and open data',
                'slug' => 'federalismo-y-datos-abiertos',
                'summary' => 'Notas comparadas sobre cómo provincias y municipios publican datos y qué obstáculos enfrentan.',
                'summary_en' => 'Comparative notes on how provinces and municipalities publish data and what obstacles they face.',
                'body' => "## Objetivo\n\nComparar marcos normativos y prácticas de publicación de datos en distintos niveles de gobierno.\n\n## Estado\n\nDocumento de trabajo en revisión.",
                'body_en' => "## Objective\n\nCompare regulatory frameworks and data publication practices at different levels of government.\n\n## Status\n\nWorking paper under review.",
                'year' => 2024,
                'role' => 'Autor',
                'role_en' => 'Author',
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
                'title_en' => 'Digital government and state capacity: progress report',
                'slug' => 'informe-gobierno-digital-y-capacidad-estatal',
                'summary' => 'Informe de investigación sobre las capacidades que necesitan los organismos públicos para sostener sus herramientas digitales.',
                'summary_en' => 'Research report on the capacities public agencies need to sustain their digital tools.',
                'body' => "## Resumen ejecutivo\n\nEl informe revisa literatura y experiencias comparadas sobre gobierno digital y capacidad estatal.\n\n## Hallazgos preliminares\n\nLa adopción tecnológica sin capacidades internas de mantenimiento queda frágil frente a cambios de gestión.",
                'body_en' => "## Executive summary\n\nThe report reviews literature and comparative experiences on digital government and state capacity.\n\n## Preliminary findings\n\nTechnology adoption without internal maintenance capacities remains fragile in the face of management changes.",
                'sort_order' => 1,
                'published_at' => Carbon::parse('2026-09-10'),
            ],
            [
                'kind' => 'essay',
                'title' => 'Agentes de IA en la investigación social: notas metodológicas',
                'title_en' => 'AI agents in social research: methodological notes',
                'slug' => 'agentes-de-ia-en-la-investigacion-social',
                'summary' => 'Ensayo sobre el uso declarado de agentes de inteligencia artificial para revisión documental y sistematización de evidencia.',
                'summary_en' => 'Essay on the declared use of artificial intelligence agents for document review and evidence systematisation.',
                'body' => "## Punto de partida\n\nLos agentes de IA pueden acelerar la revisión documental, pero exigen registro de fuentes y verificación humana.\n\n## Propuesta\n\nToda investigación debería declarar qué herramientas usó y cómo verificó sus resultados.",
                'body_en' => "## Starting point\n\nAI agents can speed up document review, but they require source tracking and human verification.\n\n## Proposal\n\nEvery research project should declare which tools it used and how it verified its results.",
                'sort_order' => 2,
                'published_at' => Carbon::parse('2026-05-22'),
            ],
        ];

        foreach ($writings as $writing) {
            Writing::query()->updateOrCreate(['slug' => $writing['slug']], $writing);
        }

        $posts = [
            [
                'topic' => 'teoria-politica',
                'title' => 'Representación, rendición de cuentas y el problema de la confianza',
                'title_en' => 'Representation, accountability and the problem of trust',
                'slug' => 'representacion-rendicion-de-cuentas-y-confianza',
                'summary' => 'Notas para pensar por qué la legitimidad democrática depende de mecanismos concretos de control ciudadano.',
                'summary_en' => 'Notes on why democratic legitimacy depends on concrete mechanisms of citizen oversight.',
                'body' => "## Representar no es sustituir\n\nLa representación política supone una relación de doble vía: quienes deciden deben poder rendir cuentas de sus decisiones ante quienes los eligieron.\n\n## Confianza y verificación\n\nLa confianza pública no se sostiene solo en discursos. Depende de reglas claras, información accesible y organismos capaces de controlar el poder.\n\n## Una pregunta de diseño institucional\n\nQué mecanismos concretos permiten que la ciudadanía verifique decisiones y exija responsabilidades es una pregunta central de la teoría política contemporánea.",
                'body_en' => "## Representing is not replacing\n\nPolitical representation implies a two-way relationship: decision-makers must be able to account for their decisions to those who elected them.\n\n## Trust and verification\n\nPublic trust is not sustained by speeches alone. It depends on clear rules, accessible information and bodies capable of overseeing power.\n\n## A question of institutional design\n\nWhich concrete mechanisms allow citizens to verify decisions and demand accountability is a central question in contemporary political theory.",
                'sort_order' => 1,
                'published_at' => Carbon::parse('2026-12-12'),
            ],
            [
                'topic' => 'politicas-publicas',
                'title' => 'Compras públicas como política de capacidad estatal',
                'title_en' => 'Public procurement as state capacity policy',
                'slug' => 'compras-publicas-como-politica-de-capacidad-estatal',
                'summary' => 'Comprar bien no es solo ahorrar: es una decisión sobre qué capacidades técnicas y tecnológicas construye el Estado.',
                'summary_en' => 'Buying well is not just saving money: it is a decision about which technical and technological capacities the State builds.',
                'body' => "## Más allá del precio\n\nLas compras públicas suelen evaluarse por el ahorro inmediato. Sin embargo, también definen qué proveedores se fortalecen y qué conocimiento técnico queda dentro de las organizaciones.\n\n## Capacidades para sostener lo comprado\n\nIncorporar tecnología sin equipos capaces de mantenerla produce dependencia y fragilidad. Los pliegos pueden exigir documentación, transferencia y mantenimiento.\n\n## Transparencia como herramienta\n\nPublicar datos abiertos de licitaciones permite detectar concentración de proveedores y mejorar la rendición de cuentas.",
                'body_en' => "## Beyond price\n\nPublic procurement is often judged by immediate savings. Yet it also defines which suppliers grow stronger and what technical knowledge stays inside organizations.\n\n## Capacities to sustain what is bought\n\nBuying technology without teams able to maintain it creates dependency and fragility. Tender documents can require documentation, knowledge transfer and maintenance.\n\n## Transparency as a tool\n\nPublishing open tender data makes it possible to detect supplier concentration and improve accountability.",
                'sort_order' => 2,
                'published_at' => Carbon::parse('2026-11-26'),
            ],
            [
                'topic' => 'ia',
                'title' => 'Agentes de IA en investigación social: una nota de método',
                'title_en' => 'AI agents in social research: a methodological note',
                'slug' => 'agentes-de-ia-en-investigacion-social-nota-de-metodo',
                'summary' => 'Qué cambia y qué no cuando se usan agentes de IA para revisar literatura y sistematizar evidencia.',
                'summary_en' => 'What changes and what does not when AI agents are used to review literature and systematise evidence.',
                'body' => "## La herramienta no es el método\n\nUn agente de IA puede acelerar la búsqueda y el resumen de documentos, pero no define por sí mismo qué evidencia es relevante ni cómo se interpreta.\n\n## Registro y verificación\n\nToda investigación que use estas herramientas debería declarar qué modelo, qué fuentes y qué criterios de verificación humana aplicó.\n\n## Lo que sigue siendo humano\n\nFormular la pregunta, interpretar los hallazgos y asumir la responsabilidad del argumento continúan siendo tareas del investigador.",
                'body_en' => "## The tool is not the method\n\nAn AI agent can speed up document search and summarising, but it does not by itself define which evidence matters or how it should be interpreted.\n\n## Record and verification\n\nAny research using these tools should declare which model, which sources and which human verification criteria were applied.\n\n## What remains human\n\nPosing the question, interpreting findings and taking responsibility for the argument remain the researcher's tasks.",
                'sort_order' => 3,
                'published_at' => Carbon::parse('2026-11-05'),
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
            'footer_heading' => Lang::get('sections.politics.footer.heading', [], 'es'),
            'footer_heading_en' => Lang::get('sections.politics.footer.heading', [], 'en'),
            'footer_text' => Lang::get('sections.politics.footer.text', [], 'es'),
            'footer_text_en' => Lang::get('sections.politics.footer.text', [], 'en'),
            'footer_tagline' => Lang::get('sections.politics.footer.tagline', [], 'es'),
            'footer_tagline_en' => Lang::get('sections.politics.footer.tagline', [], 'en'),
            'contact_email' => 'pcg.4433@gmail.com',
            'contact_github_url' => 'https://github.com/piedracobalto',
            'contact_linkedin_url' => 'https://www.linkedin.com/in/pedro-cuomo-ghio',
        ];
    }
}
