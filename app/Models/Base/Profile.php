<?php

namespace App\Models\Base;

use App\Models\Concerns\HasLocalizedFields;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

abstract class Profile extends Model
{
    use HasLocalizedFields, HasUlids;

    protected $table = 'profiles';

    protected $fillable = [
        'headline',
        'headline_en',
        'summary',
        'summary_en',
        'photo_media_id',
        'footer_heading',
        'footer_heading_en',
        'footer_text',
        'footer_text_en',
        'footer_tagline',
        'footer_tagline_en',
        'contact_email',
        'contact_github_url',
        'contact_linkedin_url',
    ];

    /**
     * El "Sobre mí" es un singleton por base de negocio.
     */
    public static function current(): ?static
    {
        return static::query()->with(['blocks', 'photo', 'socialLinks'])->first();
    }

    protected function headline(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->localized('headline'));
    }

    protected function summary(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->localized('summary'));
    }

    protected function footerHeading(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->localized('footer_heading'));
    }

    protected function footerText(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->localized('footer_text'));
    }

    protected function footerTagline(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->localized('footer_tagline'));
    }
}
