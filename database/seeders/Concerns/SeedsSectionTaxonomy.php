<?php

namespace Database\Seeders\Concerns;

use App\Enums\Section;
use Illuminate\Support\Str;

trait SeedsSectionTaxonomy
{
    protected function seedTaxonomy(Section $section): void
    {
        $categoryModel = $section->categoryModel();

        foreach ($section->subsections() as $slug => $subsection) {
            $source = $subsection['source'];
            $items = [];

            if ($source === 'posts') {
                foreach ($section->topics() as $index => $topic) {
                    $items[] = [
                        'slug' => $topic,
                        'key' => "sections.{$section->value}.topics.{$topic}",
                        'sort_order' => $index,
                    ];
                }
            } else {
                foreach ($subsection['kinds'] as $index => $kind) {
                    $items[] = [
                        'slug' => $kind,
                        'key' => "sections.{$section->value}.kinds.{$kind}",
                        'sort_order' => $index,
                    ];
                }
            }

            foreach ($items as $item) {
                $name = (string) trans($item['key'], [], 'es');
                $nameEn = (string) trans($item['key'], [], 'en');

                if ($name === $item['key']) {
                    $name = Str::headline($item['slug']);
                }

                if ($nameEn === $item['key']) {
                    $nameEn = $name;
                }

                $categoryModel::query()->firstOrCreate(
                    [
                        'source' => $source,
                        'subsection' => $slug,
                        'slug' => $item['slug'],
                    ],
                    [
                        'name' => $name,
                        'name_en' => $nameEn,
                        'sort_order' => $item['sort_order'],
                    ],
                );
            }
        }
    }
}
