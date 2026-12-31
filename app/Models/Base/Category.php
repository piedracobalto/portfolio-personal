<?php

namespace App\Models\Base;

use App\Models\Concerns\HasLocalizedFields;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

abstract class Category extends Model
{
    use HasLocalizedFields, HasUlids;

    protected $table = 'categories';

    protected $fillable = [
        'source',
        'subsection',
        'slug',
        'name',
        'name_en',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    public function subcategories(): HasMany
    {
        $model = preg_replace('/\\\\Category$/', '\\\\Subcategory', static::class);

        return $this->hasMany($model, 'category_id')->orderBy('sort_order');
    }

    protected function name(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->localized('name'));
    }
}
