<?php

namespace Database\Seeders;

use App\Enums\Section;
use App\Models\Music\Post;
use App\Models\Music\Profile;
use App\Models\Music\Project;
use Database\Seeders\Concerns\SeedsSectionTaxonomy;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Lang;

class MusicSeeder extends Seeder
{
    use SeedsSectionTaxonomy;

    public function run(): void
    {
        $this->seedTaxonomy(Section::Music);

        $profile = Profile::query()->firstOrNew([]);
        $profile->fill([
            'headline' => 'Música, grabación y producción.',
            'headline_en' => 'Music, recording and production.',
            'summary' => 'Canciones propias, producciones para otros artistas y plugins de audio: de la primera idea al máster.',
            'summary_en' => 'Original songs, productions for other artists and audio plugins: from the first idea to the master.',
            ...$this->footer(),
        ])->save();

        $profile->blocks()->delete();

        $blocks = [
            [
                'kicker' => 'TRAYECTORIA',
                'kicker_en' => 'BACKGROUND',
                'title' => 'De la idea a poder escucharlo',
                'title_en' => 'From the idea to hearing it',
                'body' => "Trabajo la música como **músico y productor**: compongo, grabo, mezclo y masterizo, y acompaño a otros artistas en cada etapa de una producción.\n\nTodas las etapas son igual de importantes para hacer una obra musical.",
                'body_en' => "I work with music as a **musician and producer**: I compose, record, mix and master, and accompany other artists through every stage of a production.\n\nEvery stage is equally important when making a musical work.",
            ],
            [
                'kicker' => 'PROCESO',
                'kicker_en' => 'PROCESS',
                'title' => 'La escucha',
                'title_en' => 'Listening',
                'body' => "Grabación, edición, mezcla y masterización al servicio de la obra musical y del artista.\n\nCada proyecto tiene sus características únicas que deben ser analizadas para luego materializarlas.",
                'body_en' => "Recording, editing, mixing and mastering at the service of the musical work and the artist.\n\nEvery project has unique characteristics that need to be analysed before bringing them to life.",
            ],
            [
                'kicker' => 'HERRAMIENTAS',
                'kicker_en' => 'TOOLS',
                'title' => 'Desarrollo personalizado de plugins',
                'title_en' => 'Custom plugin development',
                'body' => 'Desarrollo plugins de audio a medida según la necesidad de cada persona: herramientas pensadas para su flujo de trabajo y para resolver problemas concretos de producción musical.',
                'body_en' => "I develop custom audio plugins according to each person's needs: tools designed for their workflow and to solve specific music production problems.",
            ],
            [
                'kicker' => 'FORMACIÓN',
                'kicker_en' => 'EDUCATION',
                'title' => 'Producción musical y composición',
                'title_en' => 'Music production and composition',
                'body' => "- **Profesorado Superior en Producción Musical** · Conservatorio Superior de Música de la Ciudad de Buenos Aires «Astor Piazzolla», 2021–2024.\n- **Tecnicatura Superior en Producción Musical** · Conservatorio Superior de Música de la Ciudad de Buenos Aires «Astor Piazzolla», 2021–2024.\n- **Profesorado Superior en Composición** · Conservatorio Superior de Música Manuel de Falla, 2017–2024.",
                'body_en' => "- **Higher Teaching Degree in Music Production** · Conservatorio Superior de Música de la Ciudad de Buenos Aires «Astor Piazzolla», 2021–2024.\n- **Higher Technical Degree in Music Production** · Conservatorio Superior de Música de la Ciudad de Buenos Aires «Astor Piazzolla», 2021–2024.\n- **Higher Teaching Degree in Composition** · Conservatorio Superior de Música Manuel de Falla, 2017–2024.",
            ],
            [
                'kicker' => 'DOCENCIA',
                'kicker_en' => 'TEACHING',
                'title' => 'Docencia de música',
                'title_en' => 'Music teaching',
                'body' => "Docente de Música en organismos escolares públicos de la Ciudad de Buenos Aires (2017–2022): nivel inicial, primaria, secundaria y superior.\n\nLa docencia atraviesa mi forma de producir: **planificar** cada etapa del proceso, **escuchar** con atención lo que la obra y el artista necesitan, y **explicar** cada decisión musical con claridad para que la producción se entienda y se comparta.",
                'body_en' => "Music teacher at public schools in the City of Buenos Aires (2017–2022): early childhood, primary, secondary and higher education.\n\nTeaching shapes the way I produce: **planning** every stage of the process, **listening** closely to what the work and the artist need, and **explaining** every musical decision clearly so the production is understood and shared.",
            ],
        ];

        foreach ($blocks as $index => $block) {
            $profile->blocks()->create([...$block, 'sort_order' => $index]);
        }

        $projects = [
            [
                'kind' => 'track',
                'title' => 'Luz de invierno',
                'title_en' => 'Winter Light',
                'slug' => 'luz-de-invierno',
                'summary' => 'Canción de cámara grabada en una sola sesión: voz, guitarra y un sintetizador modular.',
                'summary_en' => 'Chamber song recorded in a single session: voice, guitar and a modular synthesizer.',
                'body' => "## Proceso\n\nGrabada en toma única con dos micrófonos sobre la voz y un par estéreo para la guitarra. El sintetizador se sumó después, sin cuantizar.\n\n## Mezcla\n\nMezcla en Reaper con corrección mínima: lo que suena es lo que se tocó.",
                'body_en' => "## Process\n\nRecorded in one take with two microphones on the voice and a stereo pair for the guitar. The synthesizer was added later, without quantization.\n\n## Mix\n\nMixed in Reaper with minimal correction: what you hear is what was played.",
                'year' => 2026,
                'role' => 'Composición, grabación, mezcla y master',
                'role_en' => 'Composition, recording, mixing and mastering',
                'sort_order' => 1,
                'published_at' => Carbon::parse('2026-11-10'),
            ],
            [
                'kind' => 'production',
                'title' => 'Cuaderno de campo',
                'title_en' => 'Field Notebook',
                'slug' => 'cuaderno-de-campo',
                'summary' => 'EP de cinco temas producido íntegramente en Reaper para un trío de folk experimental.',
                'summary_en' => 'Five-track EP produced entirely in Reaper for an experimental folk trio.',
                'body' => "## Producción\n\nCinco temas, cinco días de grabación y una regla: nada que no pueda tocarse en vivo.\n\n## Resultado\n\nUn EP que conserva el ruido de la sala y la respiración entre frases.",
                'body_en' => "## Production\n\nFive tracks, five days of recording and one rule: nothing that can't be played live.\n\n## Result\n\nAn EP that keeps the room noise and the breath between phrases.",
                'year' => 2025,
                'role' => 'Producción musical y mezcla',
                'role_en' => 'Music production and mixing',
                'sort_order' => 2,
                'published_at' => Carbon::parse('2025-09-18'),
            ],
            [
                'kind' => 'plugin',
                'title' => 'Saturador de cinta S-01',
                'title_en' => 'S-01 Tape Saturator',
                'slug' => 'saturador-de-cinta-s-01',
                'summary' => 'Plugin de saturación suave con compensación de ganancia y control de énfasis en altos.',
                'summary_en' => 'Soft saturation plugin with gain compensation and high-end emphasis control.',
                'body' => "## Desarrollo\n\nPlugin de audio desarrollado para uso propio en Reaper. Modela la compresión natural de la cinta sin ensuciar el bajo.\n\n## Documentación\n\nIncluye manual de uso y ajustes de fábrica para voz, batería y bus de mezcla.",
                'body_en' => "## Development\n\nAudio plugin developed for my own use in Reaper. It models the natural compression of tape without muddying the low end.\n\n## Documentation\n\nIncludes a user manual and factory presets for voice, drums and mix bus.",
                'year' => 2026,
                'role' => 'Desarrollo DSP y diseño de interfaz',
                'role_en' => 'DSP development and interface design',
                'sort_order' => 3,
                'published_at' => Carbon::parse('2026-06-02'),
            ],
        ];

        foreach ($projects as $project) {
            Project::query()->updateOrCreate(['slug' => $project['slug']], $project);
        }

        $posts = [
            [
                'topic' => 'produccion',
                'title' => 'Cómo preparar una sesión de mezcla antes de tocar un fader',
                'title_en' => 'How to prepare a mix session before touching a fader',
                'slug' => 'preparar-una-sesion-de-mezcla',
                'summary' => 'Orden, referencias y decisiones tomadas en frío: la mezcla empieza mucho antes del primer movimiento.',
                'summary_en' => 'Order, references and decisions made calmly: the mix starts long before the first move.',
                'body' => "## Antes de abrir el proyecto\n\nEscuchar la canción terminada de punta a punta y anotar qué necesita. Definir una referencia clara y revisar que todas las tomas estén nombradas y alineadas.\n\n## Orden antes que procesadores\n\nLimpieza, edición, balance de niveles y paneo. Los procesadores vienen después: primero hay que entender qué pide la obra y qué está de más.\n\n## La decisión más importante\n\nSaber cuándo parar. Una mezcla que se puede escuchar completa sin fatiga ya cumplió su trabajo.",
                'body_en' => "## Before opening the project\n\nListen to the finished song from start to end and write down what it needs. Set a clear reference and check that every take is named and aligned.\n\n## Order before processors\n\nCleanup, editing, level balance and panning. Processors come later: first understand what the work asks for and what is unnecessary.\n\n## The most important decision\n\nKnowing when to stop. A mix that can be heard all the way through without fatigue has already done its job.",
                'sort_order' => 1,
                'published_at' => Carbon::parse('2026-12-15'),
            ],
            [
                'topic' => 'teoria-musical',
                'title' => 'La escucha antes de la teoría: forma, tensión y reposo',
                'title_en' => 'Listening before theory: form, tension and rest',
                'slug' => 'la-escucha-antes-de-la-teoria',
                'summary' => 'La teoría ayuda a nombrar lo que el oído ya detectó; no reemplaza la escucha atenta de una obra.',
                'summary_en' => 'Theory helps name what the ear already noticed; it does not replace attentive listening to a work.',
                'body' => "## Nombrar lo que suena\n\nLa armonía, el ritmo y la forma son mapas. Sirven para entender por qué una sección pide volver o por qué un silencio pesa tanto como un acorde.\n\n## Tensión y reposo\n\nToda obra respira entre momentos de tensión y de descanso. Escuchar esos ciclos antes de analizarlos permite decidir qué conservar y qué cambiar en una producción.\n\n## Teoría al servicio del oído\n\nUn buen análisis no cierra la obra: abre preguntas nuevas sobre lo que se escucha.",
                'body_en' => "## Naming what we hear\n\nHarmony, rhythm and form are maps. They help explain why a section asks to return or why a silence weighs as much as a chord.\n\n## Tension and rest\n\nEvery work breathes between moments of tension and rest. Listening to those cycles before analysing them makes it easier to decide what to keep and what to change in a production.\n\n## Theory at the service of the ear\n\nGood analysis does not close a work: it opens new questions about what we hear.",
                'sort_order' => 2,
                'published_at' => Carbon::parse('2026-11-28'),
            ],
            [
                'topic' => 'plugins',
                'title' => 'Qué conviene medir antes de escribir un plugin de audio',
                'title_en' => 'What to measure before writing an audio plugin',
                'slug' => 'que-medir-antes-de-escribir-un-plugin-de-audio',
                'summary' => 'Del problema concreto a la curva de respuesta: mediciones útiles para no diseñar de memoria.',
                'summary_en' => 'From a concrete problem to the response curve: useful measurements so you do not design from memory.',
                'body' => "## Empezar por el problema\n\nAntes de pensar en el procesador, definir qué situación concreta resuelve: controlar un pico, dar densidad a una voz o recuperar aire en un bus saturado.\n\n## Medir el hardware y la referencia\n\nSi se modela un equipo real, medir su respuesta en frecuencia, saturación y comportamiento frente a transitorios. Una curva de referencia evita decisiones arbitrarias.\n\n## Probar con material real\n\nBaterías, voces y buses: si el plugin mejora el trabajo en contexto, la interfaz y los controles pueden diseño más simple.",
                'body_en' => "## Start with the problem\n\nBefore thinking about the processor, define which concrete situation it solves: controlling a peak, adding density to a voice or recovering air on a saturated bus.\n\n## Measure the hardware and the reference\n\nWhen modelling real equipment, measure its frequency response, saturation and transient behaviour. A reference curve avoids arbitrary decisions.\n\n## Test with real material\n\nDrums, voices and buses: if the plugin improves the work in context, the interface and controls can become simpler.",
                'sort_order' => 3,
                'published_at' => Carbon::parse('2026-11-08'),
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
            'footer_heading' => Lang::get('sections.music.footer.heading', [], 'es'),
            'footer_heading_en' => Lang::get('sections.music.footer.heading', [], 'en'),
            'footer_text' => Lang::get('sections.music.footer.text', [], 'es'),
            'footer_text_en' => Lang::get('sections.music.footer.text', [], 'en'),
            'footer_tagline' => Lang::get('sections.music.footer.tagline', [], 'es'),
            'footer_tagline_en' => Lang::get('sections.music.footer.tagline', [], 'en'),
            'contact_email' => 'pcg.4433@gmail.com',
            'contact_github_url' => 'https://github.com/piedracobalto',
            'contact_linkedin_url' => 'https://www.linkedin.com/in/pedro-cuomo-ghio',
        ];
    }
}
