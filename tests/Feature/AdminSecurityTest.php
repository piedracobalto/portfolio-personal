<?php

use App\Models\Core\ContactMessage;
use App\Models\Dev\Post as DevPost;
use App\Models\Dev\Project as DevProject;
use App\Models\User;

beforeEach(function () {
    $this->seed();
});

function securityAdminUser(): User
{
    return User::query()->where('email', 'admin@portfolio.test')->firstOrFail();
}

it('sanitizes admin form input and strips unsafe html while rendering markdown safely', function () {
    $this->actingAs(securityAdminUser());

    $this->post(route('admin.posts.store', 'dev'), [
        'topic' => 'ia',
        'title' => 'Título <b>limpio</b><script>alert(1)</script>',
        'title_en' => "Clean title\x00",
        'slug' => '../../ruta-peligrosa',
        'summary' => '<img src=x onerror=alert(1)>Resumen saneado',
        'summary_en' => 'Clean summary',
        'body' => "## Sección\n\n<script>alert('body')</script>\n\n```html\n<div>código</div>\n```",
        'body_en' => 'Body',
        'published' => '1',
    ])->assertRedirect(route('admin.posts.index', 'dev'))->assertSessionHasNoErrors();

    $post = DevPost::query()->where('slug', 'ruta-peligrosa')->firstOrFail();

    expect($post->getRawOriginal('title'))
        ->not->toContain('<b>')
        ->not->toContain('<script')
        ->and($post->getRawOriginal('title_en'))->toBe('Clean title')
        ->and($post->getRawOriginal('summary'))->toBe('Resumen saneado')
        ->not->toContain("\x00");

    $response = $this->get('/desarrollo/blog/ruta-peligrosa')->assertOk();
    $html = $response->getContent();

    expect($html)
        ->not->toContain("<script>alert('body')</script>")
        ->not->toContain('<img src=x')
        ->not->toContain('onerror=alert');
});

it('sanitizes the login input and throttles repeated failed attempts', function () {
    $this->post('/admin/login', [
        'login' => '<b></b>',
        'password' => 'cualquiera',
    ])->assertSessionHasErrors('login');

    $this->assertGuest();

    for ($attempt = 0; $attempt < 5; $attempt++) {
        $this->post('/admin/login', [
            'login' => 'administrador-pedro-cuomo-ghio',
            'password' => "incorrecta-{$attempt}",
        ])->assertSessionHasErrors('login');
    }

    $this->assertGuest();

    $this->post('/admin/login', [
        'login' => 'administrador-pedro-cuomo-ghio',
        'password' => 'portfoliopersonalprofesional',
    ])->assertSessionHasErrors('login');

    $this->assertGuest();
});

it('rejects unsafe url schemes and slugifies manual slugs', function () {
    $this->actingAs(securityAdminUser());

    $this->put('/admin/dev/footer', [
        'footer_heading' => 'Hablemos de código.',
        'footer_text' => 'Escribime.',
        'contact_email' => 'dev@example.com',
        'contact_github_url' => 'javascript:alert(1)',
        'contact_linkedin_url' => 'https://www.linkedin.com/in/dev-example',
    ])->assertSessionHasErrors('contact_github_url');

    $this->put('/admin/settings', [
        'contact_email' => 'hola@pedro.test',
        'github_url' => 'https://github.com/piedracobalto',
        'linkedin_url' => 'data:text/html,<script>alert(1)</script>',
    ])->assertSessionHasErrors('linkedin_url');

    $this->post(route('admin.projects.store', 'dev'), [
        'kind' => 'architecture',
        'title' => 'Proyecto seguro',
        'slug' => '///..//Slug Peligroso!!',
        'summary' => 'Resumen.',
        'body' => 'Cuerpo.',
    ])->assertRedirect(route('admin.projects.index', 'dev'))->assertSessionHasNoErrors();

    expect(DevProject::query()->where('slug', 'slug-peligroso')->exists())->toBeTrue();
});

it('only allows the configured admin account into the backoffice and contact inbox', function () {
    $message = ContactMessage::create([
        'name' => 'Ana',
        'email' => 'ana@example.com',
        'subject' => 'Consulta',
        'body' => 'Hola.',
    ]);

    $this->get('/admin/contacts')->assertRedirect(route('admin.dashboard'));
    $this->post("/admin/contacts/{$message->getKey()}/toggle")->assertRedirect(route('admin.dashboard'));
    $this->delete("/admin/contacts/{$message->getKey()}")->assertRedirect(route('admin.dashboard'));
    expect($message->fresh()->read_at)->toBeNull();

    $intruder = User::create([
        'name' => 'Intruso',
        'username' => 'intruso',
        'email' => 'intruso@example.com',
        'password' => 'contrasena-larga-123',
    ]);

    $this->actingAs($intruder);

    $this->get('/admin')->assertForbidden();
    $this->get('/admin/contacts')->assertForbidden();
    $this->post("/admin/contacts/{$message->getKey()}/toggle")->assertForbidden();
    $this->delete("/admin/contacts/{$message->getKey()}")->assertForbidden();
    expect($message->fresh()->read_at)->toBeNull();

    $this->actingAs(securityAdminUser());

    $this->get('/admin')->assertOk();
    $this->get('/admin/contacts')->assertOk();
    $this->post('/admin/contacts/abc/toggle')->assertNotFound();
});

it('escapes contact message content and sends security headers on admin pages', function () {
    ContactMessage::create([
        'name' => '<script>alert(1)</script>',
        'email' => 'ana@example.com',
        'subject' => '<img src=x onerror=alert(2)>',
        'body' => '<script>alert(3)</script>',
    ]);

    $this->actingAs(securityAdminUser());

    $response = $this->get('/admin/contacts');

    $response->assertOk();
    $response->assertDontSee('<script>alert(1)</script>', false);
    $response->assertDontSee('<script>alert(3)</script>', false);
    $response->assertDontSee('<img src=x onerror=alert(2)>', false);
    $response->assertSee('&lt;script&gt;alert(3)&lt;/script&gt;', false);

    expect($response->headers->get('X-Content-Type-Options'))->toBe('nosniff')
        ->and($response->headers->get('X-Frame-Options'))->toBe('DENY')
        ->and($response->headers->get('Referrer-Policy'))->toBe('strict-origin-when-cross-origin')
        ->and($response->headers->get('Permissions-Policy'))->toContain('camera=()')
        ->and($response->headers->get('Cache-Control'))->toContain('no-store')
        ->and($response->headers->get('X-Robots-Tag'))->toBe('noindex, nofollow')
        ->and($response->headers->get('Content-Security-Policy'))
        ->toContain("script-src 'self'")
        ->toContain("frame-ancestors 'none'");

    $this->get('/admin')->assertOk()
        ->assertHeader('X-Frame-Options', 'DENY');
});

it('throttles login attempts per ip even when the username rotates', function () {
    for ($attempt = 0; $attempt < 15; $attempt++) {
        $this->post('/admin/login', [
            'login' => "intruso-{$attempt}",
            'password' => 'incorrecta',
        ])->assertSessionHasErrors('login');
    }

    $this->assertGuest();

    $this->post('/admin/login', [
        'login' => 'administrador-pedro-cuomo-ghio',
        'password' => 'portfoliopersonalprofesional',
    ])->assertSessionHasErrors('login');

    $this->assertGuest();
});
