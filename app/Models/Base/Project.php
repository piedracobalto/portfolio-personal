<?php

namespace App\Models\Base;

use App\Models\Concerns\RendersMarkdown;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

abstract class Project extends Model
{
    use HasUlids, RendersMarkdown;

    protected $table = 'projects';

    protected $fillable = [
        'kind',
        'title',
        'slug',
        'summary',
        'body',
        'year',
        'role',
        'external_urls',
        'cover_media_id',
        'is_featured',
        'sort_order',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'external_urls' => 'array',
            'is_featured' => 'boolean',
            'year' => 'integer',
            'sort_order' => 'integer',
            'published_at' => 'datetime',
        ];
    }

    public function scopePublished(Builder $query): void
    {
        $query->whereNotNull('published_at');
    }

    public function scopeFeatured(Builder $query): void
    {
        $query->where('is_featured', true);
    }

    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('sort_order')->orderByDesc('published_at');
    }
}
