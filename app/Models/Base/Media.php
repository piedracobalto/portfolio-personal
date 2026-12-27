<?php

namespace App\Models\Base;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

abstract class Media extends Model
{
    use HasUlids;

    protected $table = 'media';

    protected $fillable = [
        'path',
        'name',
        'alt_text',
        'width',
        'height',
        'mime',
        'size_bytes',
    ];

    protected function casts(): array
    {
        return [
            'width' => 'integer',
            'height' => 'integer',
            'size_bytes' => 'integer',
        ];
    }
}
