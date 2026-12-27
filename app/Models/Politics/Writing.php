<?php

namespace App\Models\Politics;

use App\Models\Base\Writing as BaseWriting;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Writing extends BaseWriting
{
    protected $connection = 'politics';

    public function pdf(): BelongsTo
    {
        return $this->belongsTo(Downloadable::class, 'pdf_downloadable_id');
    }
}
