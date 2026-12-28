<?php

namespace App\Models\Base;

use App\Models\Concerns\HasLocalizedFields;
use App\Models\Concerns\RendersMarkdown;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

abstract class ProfileBlock extends Model
{
    use HasLocalizedFields, HasUlids, RendersMarkdown;

    protected $table = 'profile_blocks';

    protected $fillable = [
        'profile_id',
        'kicker',
        'kicker_en',
        'title',
        'title_en',
        'body',
        'body_en',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    protected function kicker(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->localized('kicker'));
    }

    protected function title(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->localized('title'));
    }

    protected function body(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->localized('body'));
    }
}
