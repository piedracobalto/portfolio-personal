<?php

namespace App\Models\Base;

use App\Enums\SocialPlatform;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

abstract class SocialLink extends Model
{
    use HasUlids;

    protected $table = 'social_links';

    protected $fillable = [
        'profile_id',
        'platform',
        'url',
    ];

    protected function casts(): array
    {
        return [
            'platform' => SocialPlatform::class,
        ];
    }
}
