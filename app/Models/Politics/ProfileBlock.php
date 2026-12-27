<?php

namespace App\Models\Politics;

use App\Models\Base\ProfileBlock as BaseProfileBlock;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProfileBlock extends BaseProfileBlock
{
    protected $connection = 'politics';

    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class);
    }
}
