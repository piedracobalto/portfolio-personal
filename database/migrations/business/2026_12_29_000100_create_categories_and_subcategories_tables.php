<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('source', 20);
            $table->string('subsection', 60);
            $table->string('slug', 80);
            $table->string('name');
            $table->string('name_en')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['source', 'subsection', 'slug']);
            $table->index(['source', 'subsection', 'sort_order']);
        });

        Schema::create('subcategories', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('category_id')->constrained('categories')->cascadeOnDelete();
            $table->string('slug', 80);
            $table->string('name');
            $table->string('name_en')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['category_id', 'slug']);
            $table->index(['category_id', 'sort_order']);
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->foreignUlid('subcategory_id')->nullable()->constrained('subcategories')->nullOnDelete();
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->foreignUlid('subcategory_id')->nullable()->constrained('subcategories')->nullOnDelete();
        });

        $connectionName = Schema::getConnection()->getName();
        $sectionKey = null;
        $section = null;

        foreach (config('sections', []) as $key => $config) {
            if (($config['connection'] ?? $key) === $connectionName) {
                $sectionKey = $key;
                $section = $config;

                break;
            }
        }

        if ($section !== null && $sectionKey !== null) {
            $now = now();
            $rows = [];

            foreach ($section['subsections'] ?? [] as $slug => $subsection) {
                $source = $subsection['source'] ?? 'projects';
                $items = $source === 'posts' ? ($section['topics'] ?? []) : ($subsection['kinds'] ?? []);
                $group = $source === 'posts' ? 'topics' : 'kinds';

                foreach (array_values($items) as $index => $item) {
                    $translationKey = "sections.{$sectionKey}.{$group}.{$item}";
                    $name = (string) trans($translationKey, [], 'es');
                    $nameEn = (string) trans($translationKey, [], 'en');

                    if ($name === $translationKey) {
                        $name = Str::headline($item);
                    }

                    if ($nameEn === $translationKey) {
                        $nameEn = $name;
                    }

                    $rows[] = [
                        'id' => (string) Str::ulid(),
                        'source' => $source,
                        'subsection' => $slug,
                        'slug' => $item,
                        'name' => $name,
                        'name_en' => $nameEn,
                        'sort_order' => $index,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
            }

            foreach ($rows as $row) {
                Schema::getConnection()->table('categories')->updateOrInsert(
                    [
                        'source' => $row['source'],
                        'subsection' => $row['subsection'],
                        'slug' => $row['slug'],
                    ],
                    $row,
                );
            }
        }
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropConstrainedForeignId('subcategory_id');
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->dropConstrainedForeignId('subcategory_id');
        });

        Schema::dropIfExists('subcategories');
        Schema::dropIfExists('categories');
    }
};
