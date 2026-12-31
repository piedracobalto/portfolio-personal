<?php

namespace App\Models\Base;

use App\Models\Concerns\HasLocalizedFields;
use App\Models\Concerns\RendersMarkdown;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

abstract class Post extends Model
{
    use HasLocalizedFields, HasUlids, RendersMarkdown;

    protected $table = 'posts';

    protected $fillable = [
        'topic',
        'title',
        'title_en',
        'slug',
        'summary',
        'summary_en',
        'body',
        'body_en',
        'subcategory_id',
        'sort_order',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'published_at' => 'datetime',
        ];
    }

    public function scopePublished(Builder $query): void
    {
        $query->whereNotNull('published_at');
    }

    public function scopeOrdered(Builder $query): void
    {
        $query->orderByDesc('published_at')->orderBy('sort_order');
    }

    public function subcategory(): BelongsTo
    {
        $model = preg_replace('/\\\\Post$/', '\\\\Subcategory', static::class);

        return $this->belongsTo($model, 'subcategory_id');
    }

    public function readingMinutes(): int
    {
        $text = trim(strip_tags(Str::markdown((string) $this->body)));
        $words = str_word_count($text);

        return max(1, (int) ceil($words / 200));
    }

    protected function title(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->localized('title'));
    }

    protected function summary(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->localized('summary'));
    }

    protected function body(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->localized('body'));
    }
}
