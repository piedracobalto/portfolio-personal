<?php

namespace App\Models\Music;

use App\Models\Base\ProfileBlock as BaseProfileBlock;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProfileBlock extends BaseProfileBlock
{
    protected $connection = 'music';

    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class);
    }
}
