<?php

namespace App\Models\Dev;

use App\Models\Base\SocialLink as BaseSocialLink;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SocialLink extends BaseSocialLink
{
    protected $connection = 'dev';

    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class);
    }
}
