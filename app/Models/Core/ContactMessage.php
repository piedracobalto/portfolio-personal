<?php

namespace App\Models\Core;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $connection = 'core';

    protected $table = 'contact_messages';

    protected $fillable = [
        'name',
        'email',
        'topic',
        'subject',
        'body',
        'read_at',
    ];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
        ];
    }
}
