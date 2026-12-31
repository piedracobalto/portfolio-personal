<?php

namespace App\Enums;

enum SocialPlatform: string
{
    case YouTube = 'youtube';
    case Instagram = 'instagram';
    case X = 'x';

    public function label(): string
    {
        return match ($this) {
            self::YouTube => 'YouTube',
            self::Instagram => 'Instagram',
            self::X => 'X',
        };
    }
}
