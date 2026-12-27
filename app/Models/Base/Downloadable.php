<?php

namespace App\Models\Base;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

abstract class Downloadable extends Model
{
    use HasUlids;

    protected $table = 'downloadables';

    protected $fillable = [
        'title',
        'description',
        'disk',
        'path',
        'filename',
        'size_bytes',
        'mime_type',
        'version',
        'format',
        'downloads_count',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'size_bytes' => 'integer',
            'downloads_count' => 'integer',
            'published_at' => 'datetime',
        ];
    }

    public function scopePublished(Builder $query): void
    {
        $query->whereNotNull('published_at');
    }
}
