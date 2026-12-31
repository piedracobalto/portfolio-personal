<?php

namespace App\Models\Politics;

use App\Models\Base\Profile as BaseProfile;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Profile extends BaseProfile
{
    protected $connection = 'politics';

    public function blocks(): HasMany
    {
        return $this->hasMany(ProfileBlock::class)->orderBy('sort_order');
    }

    public function photo(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'photo_media_id');
    }

    public function socialLinks(): HasMany
    {
        return $this->hasMany(SocialLink::class)->orderBy('created_at')->orderBy('id');
    }
}
