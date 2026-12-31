<?php

use App\Models\Core\ContactMessage;
use App\Models\Core\Setting;
use App\Models\Dev\Downloadable as DevDownloadable;
use App\Models\Dev\Media as DevMedia;
use App\Models\Music\Media as MusicMedia;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->seed();
    $this->actingAs(User::query()->where('username', 'administrador-pedro-cuomo-ghio')->firstOrFail());
});

it('edits the global site settings in core', function () {
    $this->get('/admin/settings')->assertOk()->assertSee('Ajustes generales');

    $this->put('/admin/settings', [
        'contact_email' => 'hola@pedro.test',
        'github_url' => 'https://github.com/piedracobalto',
        'linkedin_url' => 'https://www.linkedin.com/in/pedro-cuomo-ghio',
    ])->assertRedirect(route('admin.settings.edit'))->assertSessionHasNoErrors();

    expect(Setting::get('contact_email'))->toBe('hola@pedro.test')
        ->and(Setting::get('github_url'))->toBe('https://github.com/piedracobalto')
        ->and(Setting::get('linkedin_url'))->toBe('https://www.linkedin.com/in/pedro-cuomo-ghio');

    $this->put('/admin/settings', [
        'contact_email' => 'no-es-email',
    ])->assertSessionHasErrors('contact_email');
});

it('sets the main email and per-section contact emails from settings with fallback to the main one', function () {
    $this->put('/admin/settings', [
        'contact_email' => 'principal@pedro.test',
        'section_emails' => [
            'music' => 'musica@pedro.test',
            'dev' => 'desarrollo@pedro.test',
            'politics' => '',
        ],
        'github_url' => '',
        'linkedin_url' => '',
    ])->assertRedirect(route('admin.settings.edit'))->assertSessionHasNoErrors();

    expect(Setting::get('contact_email'))->toBe('principal@pedro.test');
    $this->assertDatabaseHas('profiles', ['contact_email' => 'musica@pedro.test'], 'music');
    $this->assertDatabaseHas('profiles', ['contact_email' => 'desarrollo@pedro.test'], 'dev');
    $this->assertDatabaseHas('profiles', ['contact_email' => null], 'politics');

    $this->get('/musica')->assertOk()->assertSee('musica@pedro.test')->assertDontSee('principal@pedro.test');
    $this->get('/desarrollo')->assertOk()->assertSee('desarrollo@pedro.test');
    $this->get('/ciencia-politica')->assertOk()->assertSee('principal@pedro.test')->assertDontSee('pcg.4433@gmail.com');

    $this->get('/admin/settings')->assertOk()->assertSee('musica@pedro.test')->assertSee('desarrollo@pedro.test');
    $this->get('/admin/politics/footer')->assertOk()->assertSee('principal@pedro.test');

    $this->put('/admin/settings', [
        'contact_email' => 'principal@pedro.test',
        'section_emails' => ['music' => 'no-es-email'],
    ])->assertSessionHasErrors('section_emails.music');
});

it('lists and moderates contact messages in core', function () {
    $message = ContactMessage::create([
        'name' => 'Ana',
        'email' => 'ana@example.com',
        'topic' => 'dev',
        'subject' => 'Consulta de desarrollo',
        'body' => 'Hola, quiero automatizar un proceso.',
    ]);

    $index = $this->get('/admin/contacts');
    $index->assertOk();
    $index->assertSee('Consulta de desarrollo');
    $index->assertSee('ana@example.com');
    $index->assertSee('Hola, quiero automatizar un proceso.');
    $index->assertSee('Sin leer');

    $this->post("/admin/contacts/{$message->getKey()}/toggle")->assertRedirect();
    expect($message->fresh()->read_at)->not->toBeNull();

    $this->get('/admin/contacts')->assertOk()->assertSee('Leído');

    $this->post("/admin/contacts/{$message->getKey()}/toggle")->assertRedirect();
    expect($message->fresh()->read_at)->toBeNull();

    $this->delete("/admin/contacts/{$message->getKey()}")->assertRedirect(route('admin.contacts.index'));
    expect(ContactMessage::query()->find($message->getKey()))->toBeNull();
});

it('uploads, lists and deletes media per section with mandatory alt text', function () {
    Storage::fake('public');

    $response = $this->post('/admin/music/media', [
        'image' => UploadedFile::fake()->create('portada.jpg', 80, 'image/jpeg'),
        'name' => 'Portada de estudio',
        'alt_text' => 'Pedro en el estudio de grabación',
    ]);

    $response->assertRedirect(route('admin.media.index', 'music'))->assertSessionHasNoErrors();

    $media = MusicMedia::query()->where('name', 'Portada de estudio')->firstOrFail();

    expect($media->alt_text)->toBe('Pedro en el estudio de grabación')
        ->and($media->path)->toStartWith('music/');
    Storage::disk('public')->assertExists($media->path);

    $index = $this->get('/admin/music/media');
    $index->assertOk();
    $index->assertSee('Portada de estudio');
    $index->assertSee('Pedro en el estudio de grabación');

    $this->post('/admin/music/media', [
        'image' => UploadedFile::fake()->create('portada.jpg', 80, 'image/jpeg'),
        'name' => 'Sin alt',
    ])->assertSessionHasErrors('alt_text');

    $this->post('/admin/music/media', [
        'image' => UploadedFile::fake()->create('documento.pdf', 80, 'application/pdf'),
        'alt_text' => 'No es imagen',
    ])->assertSessionHasErrors('image');

    $this->delete("/admin/dev/media/{$media->getKey()}")->assertNotFound();
    expect(MusicMedia::query()->find($media->getKey()))->not->toBeNull();

    $this->delete("/admin/music/media/{$media->getKey()}")->assertRedirect(route('admin.media.index', 'music'));

    expect(MusicMedia::query()->find($media->getKey()))->toBeNull();
    Storage::disk('public')->assertMissing($media->path);
    expect(DevMedia::query()->count())->toBe(0);
});

it('uploads private downloads and serves them through /descarga/{ulid}', function () {
    Storage::fake('local-private');

    $response = $this->post('/admin/dev/downloads', [
        'title' => 'Guía de despliegue',
        'description' => 'Checklist para publicar en producción.',
        'filename' => 'guia-despliegue.pdf',
        'version' => '1.0',
        'format' => 'PDF',
        'file' => UploadedFile::fake()->create('guia.pdf', 120, 'application/pdf'),
        'published' => '1',
    ]);

    $response->assertRedirect(route('admin.downloads.index', 'dev'))->assertSessionHasNoErrors();

    $downloadable = DevDownloadable::query()->where('title', 'Guía de despliegue')->firstOrFail();

    expect($downloadable->disk)->toBe('local-private')
        ->and($downloadable->filename)->toBe('guia-despliegue.pdf')
        ->and($downloadable->format)->toBe('PDF')
        ->and($downloadable->published_at)->not->toBeNull()
        ->and($downloadable->path)->toStartWith('dev/');

    Storage::disk('local-private')->assertExists($downloadable->path);

    $download = $this->get("/descarga/{$downloadable->getKey()}");
    $download->assertOk();
    expect((string) $download->headers->get('content-disposition'))->toContain('guia-despliegue.pdf')
        ->and($downloadable->fresh()->downloads_count)->toBe(1);

    $this->post('/admin/dev/downloads', [
        'title' => 'Borrador privado',
        'file' => UploadedFile::fake()->create('borrador.pdf', 40, 'application/pdf'),
    ])->assertRedirect(route('admin.downloads.index', 'dev'))->assertSessionHasNoErrors();

    $draft = DevDownloadable::query()->where('title', 'Borrador privado')->firstOrFail();

    $this->get("/descarga/{$draft->getKey()}")->assertNotFound();
    $this->get('/descarga/01ARZ3NDEKTSV4RRFFQ69G5FAV')->assertNotFound();

    $this->post("/admin/dev/downloads/{$draft->getKey()}/toggle")->assertRedirect();
    $this->get("/descarga/{$draft->getKey()}")->assertOk();

    $this->put("/admin/dev/downloads/{$downloadable->getKey()}", [
        'title' => 'Guía de despliegue v2',
        'filename' => 'guia-despliegue.pdf',
        'version' => '2.0',
        'format' => 'PDF',
        'published' => '1',
    ])->assertRedirect(route('admin.downloads.index', 'dev'))->assertSessionHasNoErrors();

    expect($downloadable->fresh()->title)->toBe('Guía de despliegue v2')
        ->and($downloadable->fresh()->version)->toBe('2.0')
        ->and($downloadable->fresh()->path)->toBe($downloadable->path);

    $this->delete("/admin/music/downloads/{$downloadable->getKey()}")->assertNotFound();

    $this->delete("/admin/dev/downloads/{$downloadable->getKey()}")->assertRedirect(route('admin.downloads.index', 'dev'));
    expect(DevDownloadable::query()->find($downloadable->getKey()))->toBeNull();
    Storage::disk('local-private')->assertMissing($downloadable->path);
});
