<?php

namespace App\Enums;

use App\Models\Base\Downloadable;
use App\Models\Base\Media;
use App\Models\Base\Profile;
use App\Models\Base\ProfileBlock;
use App\Models\Base\Project;
use App\Models\Base\Writing;

enum Section: string
{
    case Music = 'music';
    case Dev = 'dev';
    case Politics = 'politics';

    public function label(): string
    {
        return (string) $this->config('label');
    }

    public function shortLabel(): string
    {
        return (string) $this->config('short_label', $this->label());
    }

    public function tagline(): string
    {
        return (string) $this->config('tagline', '');
    }

    /**
     * @return array{heading: string, text: string, tagline: string}
     */
    public function footer(): array
    {
        /** @var array{heading: string, text: string, tagline: string} $footer */
        $footer = $this->config('footer', [
            'heading' => 'Hablemos.',
            'text' => 'Para propuestas, proyectos o investigación, escribime.',
            'tagline' => $this->label(),
        ]);

        return $footer;
    }

    public function slug(): string
    {
        return (string) $this->config('slug');
    }

    public function accent(): string
    {
        return (string) $this->config('accent', $this->value);
    }

    public function accentHex(): string
    {
        return (string) $this->config('accent_hex', '#16151A');
    }

    /**
     * CSS custom property reference used by views (e.g. text-(--accent)).
     */
    public function accentVar(): string
    {
        return "var(--color-accent-{$this->accent()})";
    }

    public function connection(): string
    {
        return (string) $this->config('connection', $this->value);
    }

    public function modelNamespace(): string
    {
        return match ($this) {
            self::Music => 'App\\Models\\Music',
            self::Dev => 'App\\Models\\Dev',
            self::Politics => 'App\\Models\\Politics',
        };
    }

    /**
     * @return class-string<Project>
     */
    public function projectModel(): string
    {
        return $this->modelNamespace().'\\Project';
    }

    /**
     * @return class-string<Profile>
     */
    public function profileModel(): string
    {
        return $this->modelNamespace().'\\Profile';
    }

    /**
     * @return class-string<ProfileBlock>
     */
    public function profileBlockModel(): string
    {
        return $this->modelNamespace().'\\ProfileBlock';
    }

    /**
     * @return class-string<Downloadable>
     */
    public function downloadableModel(): string
    {
        return $this->modelNamespace().'\\Downloadable';
    }

    /**
     * @return class-string<Media>
     */
    public function mediaModel(): string
    {
        return $this->modelNamespace().'\\Media';
    }

    public function allowsWritings(): bool
    {
        return $this === self::Politics;
    }

    /**
     * @return class-string<Writing>
     */
    public function writingModel(): string
    {
        return $this->modelNamespace().'\\Writing';
    }

    /**
     * @return array<string, array{label: string, source: string, kinds: list<string>}>
     */
    public function subsections(): array
    {
        /** @var array<string, array{label: string, source: string, kinds: list<string>}> $subsections */
        $subsections = $this->config('subsections', []);

        return $subsections;
    }

    /**
     * @return array{label: string, source: string, kinds: list<string>}|null
     */
    public function subsection(string $slug): ?array
    {
        return $this->subsections()[$slug] ?? null;
    }

    /**
     * @return array<string, string>
     */
    public function kinds(): array
    {
        /** @var array<string, string> $kinds */
        $kinds = $this->config('kinds', []);

        return $kinds;
    }

    public function kindLabel(string $kind): string
    {
        return $this->kinds()[$kind] ?? $kind;
    }

    public static function fromSlug(string $slug): ?self
    {
        foreach (self::cases() as $section) {
            if ($section->slug() === $slug) {
                return $section;
            }
        }

        return null;
    }

    private function config(string $key, mixed $default = null): mixed
    {
        return config("sections.{$this->value}.{$key}", $default);
    }
}
