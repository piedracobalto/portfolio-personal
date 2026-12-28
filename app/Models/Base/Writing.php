<?php

namespace App\Models\Base;

use App\Models\Concerns\HasLocalizedFields;
use App\Models\Concerns\RendersMarkdown;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

abstract class Writing extends Model
{
    use HasLocalizedFields, HasUlids, RendersMarkdown;

    protected $table = 'writings';

    protected $fillable = [
        'kind',
        'title',
        'title_en',
        'slug',
        'summary',
        'summary_en',
        'body',
        'body_en',
        'tags',
        'pdf_downloadable_id',
        'sort_order',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'tags' => 'array',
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
        $query->orderBy('sort_order')->orderByDesc('published_at');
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
