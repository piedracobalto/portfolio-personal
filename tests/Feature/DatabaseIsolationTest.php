<?php

use App\Enums\Section;
use App\Models\Core\ContactMessage;
use App\Models\Core\Setting;
use App\Models\Dev\Profile as DevProfile;
use App\Models\Dev\Project as DevProject;
use App\Models\Music\Profile as MusicProfile;
use App\Models\Music\Project as MusicProject;
use App\Models\Politics\Profile as PoliticsProfile;
use App\Models\Politics\Project as PoliticsProject;
use App\Models\Politics\Writing;
use Illuminate\Support\Facades\DB;

function tablesFor(string $connection): array
{
    return collect(DB::connection($connection)->select(
        "select tablename from pg_tables where schemaname = 'public' order by tablename"
    ))->pluck('tablename')->all();
}

it('resolves each section to its own connection and model namespace', function () {
    expect(Section::Music->connection())->toBe('music')
        ->and(Section::Dev->connection())->toBe('dev')
        ->and(Section::Politics->connection())->toBe('politics')
        ->and(Section::Music->projectModel())->toBe(MusicProject::class)
        ->and(Section::Dev->profileModel())->toBe(DevProfile::class)
        ->and(Section::Politics->projectModel())->toBe(PoliticsProject::class)
        ->and((new MusicProject)->getConnectionName())->toBe('music')
        ->and((new DevProject)->getConnectionName())->toBe('dev')
        ->and((new PoliticsProject)->getConnectionName())->toBe('politics')
        ->and((new Writing)->getConnectionName())->toBe('politics')
        ->and(Section::fromSlug('ciencia-politica'))->toBe(Section::Politics)
        ->and(Section::fromSlug('otra'))->toBeNull();
});

it('keeps one independent profile and content set per business database', function () {
    $this->seed();

    expect(MusicProfile::count())->toBe(1)
        ->and(DevProfile::count())->toBe(1)
        ->and(PoliticsProfile::count())->toBe(1)
        ->and(MusicProject::count())->toBe(3)
        ->and(DevProject::count())->toBe(3)
        ->and(PoliticsProject::count())->toBe(3)
        ->and(ContactMessage::count())->toBe(0);

    $this->assertDatabaseHas('profiles', ['headline' => 'Música, grabación y producción en Reaper.'], 'music');
    $this->assertDatabaseMissing('profiles', ['headline' => 'Música, grabación y producción en Reaper.'], 'dev');
    $this->assertDatabaseMissing('profiles', ['headline' => 'Música, grabación y producción en Reaper.'], 'politics');
    $this->assertDatabaseHas('profiles', ['headline' => 'Software web, herramientas propias y automatización.'], 'dev');
    $this->assertDatabaseMissing('profiles', ['headline' => 'Software web, herramientas propias y automatización.'], 'music');
});

it('creates each table only in the database that owns it', function () {
    $core = tablesFor('core');
    $music = tablesFor('music');
    $dev = tablesFor('dev');
    $politics = tablesFor('politics');

    expect($core)->toContain('users', 'settings', 'contact_messages', 'sessions')
        ->not->toContain('projects', 'profiles', 'writings');

    foreach (['music' => $music, 'dev' => $dev, 'politics' => $politics] as $tables) {
        expect($tables)->toContain('projects', 'profiles', 'profile_blocks', 'downloadables', 'media', 'downloadable_project')
            ->not->toContain('users', 'settings', 'contact_messages');
    }

    expect($politics)->toContain('writings')
        ->and($music)->not->toContain('writings')
        ->and($dev)->not->toContain('writings');
});

it('reads and writes settings and contact messages only in core', function () {
    Setting::put('contact_email', 'hola@example.com');

    expect(Setting::get('contact_email'))->toBe('hola@example.com')
        ->and(DB::connection('core')->table('settings')->where('key', 'contact_email')->exists())->toBeTrue();

    $message = ContactMessage::create([
        'name' => 'Ana',
        'email' => 'ana@example.com',
        'subject' => 'Consulta',
        'body' => 'Hola',
    ]);

    expect($message->getConnectionName())->toBe('core')
        ->and(DB::connection('core')->table('contact_messages')->count())->toBe(1);
});
