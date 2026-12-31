<?php

namespace App\Models\Music;

use App\Models\Base\SocialLink as BaseSocialLink;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SocialLink extends BaseSocialLink
{
    protected $connection = 'music';

    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class);
    }
}
