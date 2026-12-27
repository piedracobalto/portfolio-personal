<?php

namespace App\Models\Dev;

use App\Models\Base\ProfileBlock as BaseProfileBlock;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProfileBlock extends BaseProfileBlock
{
    protected $connection = 'dev';

    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class);
    }
}
