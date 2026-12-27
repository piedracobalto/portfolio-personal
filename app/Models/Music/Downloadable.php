<?php

namespace App\Models\Music;

use App\Models\Base\Downloadable as BaseDownloadable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Downloadable extends BaseDownloadable
{
    protected $connection = 'music';

    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class)
            ->withPivot('sort_order')
            ->orderBy('downloadable_project.sort_order');
    }
}
