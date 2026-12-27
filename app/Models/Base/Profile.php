<?php

namespace App\Models\Base;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

abstract class Profile extends Model
{
    use HasUlids;

    protected $table = 'profiles';

    protected $fillable = [
        'headline',
        'summary',
        'photo_media_id',
    ];

    /**
     * El "Sobre mí" es un singleton por base de negocio.
     */
    public static function current(): ?static
    {
        return static::query()->with(['blocks', 'photo'])->first();
    }
}
