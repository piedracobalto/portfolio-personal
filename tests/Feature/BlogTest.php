<?php

use App\Models\Dev\Post as DevPost;
use App\Models\Music\Post as MusicPost;

beforeEach(function () {
    $this->seed();
});

it('renders each section blog index in spanish and english with posts and topics', function () {
    $dev = $this->get('/desarrollo/blog');

    $dev->assertOk();
    $dev->assertSee('Blog');
    $dev->assertSee('Todos los temas');
    $dev->assertSee('Programación');
    $dev->assertSee('IA');
    $dev->assertSee('Ciberseguridad');
    $dev->assertSee('Laravel sin magia: límites claros entre capas');
    $dev->assertSee('Agentes de IA en el trabajo diario: qué delegar y qué no');
    $dev->assertSee('Checklist de seguridad para una aplicación Laravel en producción');
    $dev->assertSee('min de lectura');
    $dev->assertSee('href="'.route('sections.subsection', ['desarrollo', 'blog']).'"', false);

    $devEn = $this->get('/en/desarrollo/blog');

    $devEn->assertOk();
    $devEn->assertSee('All topics');
    $devEn->assertSee('Programming');
    $devEn->assertSee('Cybersecurity');
    $devEn->assertSee('Laravel without magic: clear boundaries between layers');
    $devEn->assertSee('Security checklist for a Laravel application in production');
    $devEn->assertSee('min read');
    $devEn->assertDontSee('Laravel sin magia: límites claros entre capas');
    $devEn->assertSee('href="'.route('en.sections.subsection', ['desarrollo', 'blog']).'"', false);

    $music = $this->get('/musica/blog');
    $music->assertOk();
    $music->assertSee('Cómo preparar una sesión de mezcla antes de tocar un fader');
    $music->assertSee('La escucha antes de la teoría: forma, tensión y reposo');
    $music->assertSee('Teoría musical');
    $music->assertSee('Qué conviene medir antes de escribir un plugin de audio');

    $musicEn = $this->get('/en/musica/blog');
    $musicEn->assertOk();
    $musicEn->assertSee('How to prepare a mix session before touching a fader');
    $musicEn->assertSee('Music theory');
    $musicEn->assertSee('Plugins');

    $politics = $this->get('/ciencia-politica/blog');
    $politics->assertOk();
    $politics->assertSee('Representación, rendición de cuentas y el problema de la confianza');
    $politics->assertSee('Teoría política');
    $politics->assertSee('Compras públicas como política de capacidad estatal');
    $politics->assertSee('Agentes de IA en investigación social: una nota de método');

    $politicsEn = $this->get('/en/ciencia-politica/blog');
    $politicsEn->assertOk();
    $politicsEn->assertSee('Representation, accountability and the problem of trust');
    $politicsEn->assertSee('Political theory');
    $politicsEn->assertSee('Public policy');
});

it('filters blog posts by topic in both languages', function () {
    $filtered = $this->get('/desarrollo/blog?topic=ia');

    $filtered->assertOk();
    $filtered->assertSee('Agentes de IA en el trabajo diario: qué delegar y qué no');
    $filtered->assertDontSee('Laravel sin magia: límites claros entre capas');
    $filtered->assertDontSee('Checklist de seguridad para una aplicación Laravel en producción');

    $filteredEn = $this->get('/en/desarrollo/blog?topic=ciberseguridad');

    $filteredEn->assertOk();
    $filteredEn->assertSee('Security checklist for a Laravel application in production');
    $filteredEn->assertDontSee('Laravel without magic: clear boundaries between layers');

    $unknown = $this->get('/desarrollo/blog?topic=inexistente');

    $unknown->assertOk();
    $unknown->assertSee('Laravel sin magia: límites claros entre capas');
});

it('renders a blog post detail in spanish and english', function () {
    $post = $this->get('/desarrollo/blog/agentes-de-ia-que-delegar-y-que-no');

    $post->assertOk();
    $post->assertSee('Agentes de IA en el trabajo diario: qué delegar y qué no');
    $post->assertSee('Dónde suman');
    $post->assertSee('IA');
    $post->assertSee('Por Pedro Cuomo Ghio');
    $post->assertSee('min de lectura');
    $post->assertSee('Volver al blog');
    $post->assertSee('href="'.route('sections.subsection', ['desarrollo', 'blog']).'"', false);

    $postEn = $this->get('/en/desarrollo/blog/agentes-de-ia-que-delegar-y-que-no');

    $postEn->assertOk();
    $postEn->assertSee('AI agents in daily work: what to delegate and what not to');
    $postEn->assertSee('Where they help');
    $postEn->assertSee('By Pedro Cuomo Ghio');
    $postEn->assertSee('min read');
    $postEn->assertSee('Back to blog');
    $postEn->assertDontSee('Dónde suman');

    $music = $this->get('/musica/blog/preparar-una-sesion-de-mezcla');
    $music->assertOk();
    $music->assertSee('Antes de abrir el proyecto');

    $politics = $this->get('/ciencia-politica/blog/representacion-rendicion-de-cuentas-y-confianza');
    $politics->assertOk();
    $politics->assertSee('Representar no es sustituir');
});

it('hides drafts and posts from other sections, and falls back to spanish when english is missing', function () {
    $draft = DevPost::create([
        'topic' => 'ia',
        'title' => 'Borrador privado',
        'slug' => 'borrador-privado',
        'summary' => 'Resumen.',
        'body' => 'Cuerpo.',
        'published_at' => null,
    ]);

    $this->get('/desarrollo/blog/borrador-privado')->assertNotFound();
    $this->get('/desarrollo/blog')->assertOk()->assertDontSee('Borrador privado');

    $this->get('/musica/blog/agentes-de-ia-que-delegar-y-que-no')->assertNotFound();
    $this->get('/ciencia-politica/blog/preparar-una-sesion-de-mezcla')->assertNotFound();
    $this->get('/desarrollo/blog/no-existe')->assertNotFound();

    $musicOnly = MusicPost::create([
        'topic' => 'produccion',
        'title' => 'Solo en español',
        'slug' => 'solo-en-espanol',
        'summary' => 'Resumen base.',
        'body' => 'Cuerpo base en español.',
        'published_at' => now(),
    ]);

    $this->get('/musica/blog')->assertOk()->assertSee('Solo en español');
    $this->get('/desarrollo/blog')->assertOk()->assertDontSee('Solo en español');

    $en = $this->get('/en/musica/blog/solo-en-espanol');
    $en->assertOk();
    $en->assertSee('Solo en español');
    $en->assertSee('Cuerpo base en español.');
});
