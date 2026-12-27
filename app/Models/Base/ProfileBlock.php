<?php

namespace App\Models\Base;

use App\Models\Concerns\RendersMarkdown;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

abstract class ProfileBlock extends Model
{
    use HasUlids, RendersMarkdown;

    protected $table = 'profile_blocks';

    protected $fillable = [
        'profile_id',
        'kicker',
        'title',
        'body',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }
}
