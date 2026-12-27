<?php

namespace App\Models\Dev;

use App\Models\Base\Downloadable as BaseDownloadable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Downloadable extends BaseDownloadable
{
    protected $connection = 'dev';

    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class)
            ->withPivot('sort_order')
            ->orderBy('downloadable_project.sort_order');
    }
}
