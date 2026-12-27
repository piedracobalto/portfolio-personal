<?php

namespace App\Models\Music;

use App\Models\Base\Project as BaseProject;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Project extends BaseProject
{
    protected $connection = 'music';

    public function cover(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'cover_media_id');
    }

    public function downloadables(): BelongsToMany
    {
        return $this->belongsToMany(Downloadable::class)
            ->withPivot('sort_order')
            ->orderBy('downloadable_project.sort_order');
    }
}
