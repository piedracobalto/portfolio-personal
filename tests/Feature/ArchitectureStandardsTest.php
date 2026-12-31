<?php

use App\Enums\Section;
use App\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

/**
 * @return list<class-string<Model>>
 */
function standardsModels(string $directory): array
{
    $classes = [];

    foreach (File::files(app_path("Models/{$directory}")) as $file) {
        $class = "App\\Models\\{$directory}\\{$file->getFilenameWithoutExtension()}";

        if (is_subclass_of($class, Model::class)) {
            $classes[] = $class;
        }
    }

    sort($classes);

    return $classes;
}

/**
 * @return list<array{0: Section, 1: class-string<Model>}>
 */
function standardsBusinessModels(): array
{
    $models = [];

    foreach (Section::cases() as $section) {
        foreach (standardsModels(ucfirst($section->value)) as $class) {
            $models[] = [$section, $class];
        }
    }

    return $models;
}

function standardsColumn(string $connection, string $table, string $column): ?object
{
    return DB::connection($connection)->selectOne(
        'select data_type, is_nullable, character_maximum_length
         from information_schema.columns
         where table_schema = ? and table_name = ? and column_name = ?',
        ['public', $table, $column],
    );
}

it('declares an explicit connection on every business model', function () {
    $models = standardsBusinessModels();

    expect($models)->not->toBeEmpty();

    foreach ($models as [$section, $class]) {
        $property = new ReflectionClass($class)->getProperty('connection');

        expect($property->getDeclaringClass()->getName())->toBe($class)
            ->and((new $class)->getConnectionName())->toBe($section->connection());
    }
});

it('pins every core model to the core connection and keeps base models abstract', function () {
    $coreModels = [...standardsModels('Core'), User::class];

    foreach ($coreModels as $class) {
        $property = new ReflectionClass($class)->getProperty('connection');

        expect($property->getDeclaringClass()->getName())->toBe($class)
            ->and((new $class)->getConnectionName())->toBe('core');
    }

    foreach (standardsModels('Base') as $class) {
        expect((new ReflectionClass($class))->isAbstract())->toBeTrue("{$class} debe ser abstracto");
    }
});

it('uses ulid keys on every business table and model', function () {
    foreach (Section::cases() as $section) {
        $connection = $section->connection();

        $tables = DB::connection($connection)->select(
            "select t.table_name, c.data_type, c.character_maximum_length
             from information_schema.tables t
             left join information_schema.columns c
               on c.table_schema = t.table_schema and c.table_name = t.table_name and c.column_name = 'id'
             where t.table_schema = 'public' and t.table_type = 'BASE TABLE' and t.table_name <> 'migrations'",
        );

        foreach ($tables as $table) {
            if ($table->table_name === 'downloadable_project') {
                expect(standardsColumn($connection, 'downloadable_project', 'id'))->toBeNull()
                    ->and(standardsColumn($connection, 'downloadable_project', 'downloadable_id'))->not->toBeNull()
                    ->and(standardsColumn($connection, 'downloadable_project', 'project_id'))->not->toBeNull();

                continue;
            }

            expect($table->data_type, "{$connection}.{$table->table_name}.id")
                ->toBe('character')
                ->and((int) $table->character_maximum_length)->toBe(26, "{$connection}.{$table->table_name}.id");
        }
    }

    foreach (standardsBusinessModels() as [, $class]) {
        expect(class_uses_recursive($class))->toContain(HasUlids::class);
    }
});

it('maps every business model to a table that exists in its own connection', function () {
    foreach (standardsBusinessModels() as [$section, $class]) {
        $table = (new $class)->getTable();

        expect(standardsColumn($section->connection(), $table, 'id'))
            ->not->toBeNull("{$class} apunta a {$section->connection()}.{$table} sin columna id");
    }
});

it('keeps published_at and sort_order on content tables with published and ordered scopes', function () {
    foreach (Section::cases() as $section) {
        $connection = $section->connection();

        foreach (['projects' => $section->projectModel(), 'posts' => $section->postModel()] as $table => $model) {
            $sortOrder = standardsColumn($connection, $table, 'sort_order');
            $publishedAt = standardsColumn($connection, $table, 'published_at');

            expect($sortOrder)->not->toBeNull("{$connection}.{$table}.sort_order")
                ->and($publishedAt)->not->toBeNull("{$connection}.{$table}.published_at")
                ->and($publishedAt->is_nullable)->toBe('YES')
                ->and(method_exists($model, 'scopePublished'))->toBeTrue()
                ->and(method_exists($model, 'scopeOrdered'))->toBeTrue();
        }

        expect(standardsColumn($connection, 'downloadables', 'published_at'))->not->toBeNull()
            ->and(method_exists($section->downloadableModel(), 'scopePublished'))->toBeTrue();

        foreach (['profile_blocks', 'categories', 'subcategories'] as $table) {
            expect(standardsColumn($connection, $table, 'sort_order'))->not->toBeNull("{$connection}.{$table}.sort_order");
        }
    }

    $writing = Section::Politics->writingModel();

    expect(standardsColumn('politics', 'writings', 'sort_order'))->not->toBeNull()
        ->and(standardsColumn('politics', 'writings', 'published_at'))->not->toBeNull()
        ->and(method_exists($writing, 'scopePublished'))->toBeTrue()
        ->and(method_exists($writing, 'scopeOrdered'))->toBeTrue();
});

it('keeps nullable english columns beside every translatable column', function () {
    $translations = [
        'profiles' => ['headline', 'summary', 'footer_heading', 'footer_text', 'footer_tagline'],
        'profile_blocks' => ['kicker', 'title', 'body'],
        'projects' => ['title', 'summary', 'body', 'role'],
        'posts' => ['title', 'summary', 'body'],
        'categories' => ['name'],
        'subcategories' => ['name'],
    ];

    foreach (Section::cases() as $section) {
        $connection = $section->connection();
        $map = $translations;

        if ($section === Section::Politics) {
            $map['writings'] = ['title', 'summary', 'body'];
        }

        foreach ($map as $table => $columns) {
            foreach ($columns as $column) {
                $base = standardsColumn($connection, $table, $column);
                $english = standardsColumn($connection, $table, "{$column}_en");

                expect($base)->not->toBeNull("falta {$connection}.{$table}.{$column}")
                    ->and($english)->not->toBeNull("falta {$connection}.{$table}.{$column}_en")
                    ->and($english->is_nullable)->toBe('YES', "{$connection}.{$table}.{$column}_en debe ser nullable");
            }
        }
    }
});

it('enforces unique content slugs and taxonomy uniqueness at the database level', function () {
    $expectations = [
        'projects' => [['slug']],
        'posts' => [['slug']],
        'categories' => [['source', 'subsection', 'slug']],
        'subcategories' => [['category_id', 'slug']],
    ];

    foreach (Section::cases() as $section) {
        $connection = $section->connection();
        $map = $expectations;

        if ($section === Section::Politics) {
            $map['writings'] = [['slug']];
        }

        foreach ($map as $table => $indexes) {
            $definitions = collect(DB::connection($connection)->select(
                'select indexdef from pg_indexes where schemaname = ? and tablename = ?',
                ['public', $table],
            ))->pluck('indexdef');

            foreach ($indexes as $columns) {
                $list = implode(', ', array_map(fn (string $column) => preg_quote($column, '/'), $columns));
                $pattern = '/CREATE UNIQUE INDEX .* ON public\.'.preg_quote($table, '/').' USING btree \('.$list.'\)/';

                expect($definitions->contains(fn (string $definition) => (bool) preg_match($pattern, $definition)))
                    ->toBeTrue("{$connection}.{$table} no tiene índice único sobre (".implode(', ', $columns).')');
            }
        }
    }
});

it('keeps business models isolated from other connections and avoids dynamic DB connections', function () {
    $verticals = ['Music', 'Dev', 'Politics'];

    foreach ($verticals as $own) {
        foreach (File::allFiles(app_path("Models/{$own}")) as $file) {
            $source = File::get($file->getPathname());

            foreach (array_diff($verticals, [$own]) as $other) {
                expect($source)->not->toContain("App\\Models\\{$other}\\", $file->getFilename());
            }

            expect($source)->not->toContain('App\\Models\\Core\\', $file->getFilename());
        }
    }

    foreach (File::allFiles(app_path('Models/Base')) as $file) {
        $source = File::get($file->getPathname());

        foreach ([...$verticals, 'Core'] as $forbidden) {
            expect($source)->not->toContain("App\\Models\\{$forbidden}\\", $file->getFilename());
        }
    }

    foreach (File::allFiles(app_path()) as $file) {
        if ($file->getExtension() !== 'php') {
            continue;
        }

        expect(File::get($file->getPathname()))
            ->not->toContain('DB::connection(', $file->getRelativePathname());
    }
});

it('resolves every section model through the Section enum and its own connection', function () {
    $slugs = [];

    foreach (Section::cases() as $section) {
        $slugs[] = $section->slug();

        expect(Section::fromSlug($section->slug()))->toBe($section)
            ->and($section->connection())->toBe(config("sections.{$section->value}.connection"))
            ->and($section->slug())->toBe(config("sections.{$section->value}.slug"));

        $accessors = [
            'projectModel', 'profileModel', 'profileBlockModel', 'socialLinkModel',
            'downloadableModel', 'mediaModel', 'categoryModel', 'subcategoryModel', 'postModel',
        ];

        if ($section->allowsWritings()) {
            $accessors[] = 'writingModel';
        }

        foreach ($accessors as $accessor) {
            $class = $section->{$accessor}();

            expect(class_exists($class))->toBeTrue("{$section->value}: {$class}")
                ->and((new $class)->getConnectionName())->toBe($section->connection());
        }

        foreach ($section->subsections() as $slug => $subsection) {
            expect($subsection['label'])->not->toBe('')
                ->and($subsection['source'])->toBeIn(['projects', 'posts', 'writings']);

            if ($subsection['source'] === 'writings') {
                expect($section->allowsWritings())->toBeTrue("{$section->value}.{$slug} usa writings fuera de política");
            }

            if ($subsection['source'] === 'projects') {
                expect($subsection['kinds'])->not->toBeEmpty("{$section->value}.{$slug} sin kinds");
            }
        }
    }

    expect(array_unique($slugs))->toHaveCount(count(Section::cases()));
});

it('requires alt text on every media row in every business database', function () {
    foreach (Section::cases() as $section) {
        $column = standardsColumn($section->connection(), 'media', 'alt_text');

        expect($column)->not->toBeNull()
            ->and($column->is_nullable)->toBe('NO', "{$section->connection()}.media.alt_text debe ser NOT NULL");
    }
});
