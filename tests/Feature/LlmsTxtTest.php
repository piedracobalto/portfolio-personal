<?php

use App\Enums\Section;

it('publishes an llms.txt covering every section, subsection and language', function () {
    $path = public_path('llms.txt');

    expect(is_file($path))->toBeTrue();

    $content = file_get_contents($path);

    expect($content)->toStartWith("# Pedro Cuomo Ghio\n")
        ->and($content)->toContain('> Portfolio profesional de Pedro Cuomo Ghio')
        ->and($content)->toContain('/admin')
        ->and($content)->toContain('/descarga/{ulid}');

    foreach (Section::cases() as $section) {
        expect($content)->toContain("/{$section->slug()}")
            ->and($content)->toContain("/en/{$section->slug()}");

        foreach (array_keys($section->subsections()) as $subsection) {
            expect($content)->toContain("/{$section->slug()}/{$subsection}");
        }
    }
});
