<?php

namespace App\Enums;

use App\Models\Base\Category;
use App\Models\Base\Downloadable;
use App\Models\Base\Media;
use App\Models\Base\Post;
use App\Models\Base\Profile;
use App\Models\Base\ProfileBlock;
use App\Models\Base\Project;
use App\Models\Base\SocialLink;
use App\Models\Base\Subcategory;
use App\Models\Base\Writing;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Str;

enum Section: string
{
    case Music = 'music';
    case Dev = 'dev';
    case Politics = 'politics';

    public function label(): string
    {
        return (string) __("sections.{$this->value}.label");
    }

    public function shortLabel(): string
    {
        return (string) __("sections.{$this->value}.short_label");
    }

    public function tagline(): string
    {
        return (string) __("sections.{$this->value}.tagline");
    }

    public function worksHeading(): string
    {
        return (string) __("sections.{$this->value}.works_heading");
    }

    /**
     * @return array{heading: string, text: string, tagline: string}
     */
    public function footer(): array
    {
        return [
            'heading' => (string) __("sections.{$this->value}.footer.heading"),
            'text' => (string) __("sections.{$this->value}.footer.text"),
            'tagline' => (string) __("sections.{$this->value}.footer.tagline"),
        ];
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
     * @return class-string<SocialLink>
     */
    public function socialLinkModel(): string
    {
        return $this->modelNamespace().'\\SocialLink';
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

    /**
     * @return class-string<Category>
     */
    public function categoryModel(): string
    {
        return $this->modelNamespace().'\\Category';
    }

    /**
     * @return class-string<Subcategory>
     */
    public function subcategoryModel(): string
    {
        return $this->modelNamespace().'\\Subcategory';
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
     * @return class-string<Post>
     */
    public function postModel(): string
    {
        return $this->modelNamespace().'\\Post';
    }

    /**
     * @return list<string>
     */
    public function topics(): array
    {
        /** @var list<string> $topics */
        $topics = $this->config('topics', []);

        return $topics;
    }

    public function topicLabel(string $topic): string
    {
        $category = $this->categoryModel()::query()
            ->where('source', 'posts')
            ->where('slug', $topic)
            ->first();

        if ($category !== null) {
            return (string) $category->name;
        }

        $key = "sections.{$this->value}.topics.{$topic}";

        return Lang::has($key) ? (string) __($key) : Str::headline($topic);
    }

    /**
     * @return array<string, array{label: string, source: string, kinds: list<string>}>
     */
    public function subsections(): array
    {
        /** @var array<string, array{source: string, kinds: list<string>}> $configured */
        $configured = $this->config('subsections', []);

        $subsections = [];

        foreach ($configured as $slug => $subsection) {
            $subsections[$slug] = [
                'label' => (string) __("sections.{$this->value}.subsections.{$slug}.label"),
                'source' => $subsection['source'],
                'kinds' => $subsection['kinds'],
            ];
        }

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
        /** @var list<string> $configured */
        $configured = $this->config('kinds', []);

        $kinds = [];

        foreach ($configured as $kind) {
            $kinds[$kind] = (string) __("sections.{$this->value}.kinds.{$kind}");
        }

        return $kinds;
    }

    public function kindLabel(string $kind): string
    {
        $category = $this->categoryModel()::query()
            ->where('slug', $kind)
            ->whereIn('source', ['projects', 'writings'])
            ->first();

        if ($category !== null) {
            return (string) $category->name;
        }

        $key = "sections.{$this->value}.kinds.{$kind}";

        return Lang::has($key) ? (string) __($key) : $kind;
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
