<?php

namespace App\Models\Politics;

use App\Models\Base\SocialLink as BaseSocialLink;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SocialLink extends BaseSocialLink
{
    protected $connection = 'politics';

    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class);
    }
}
