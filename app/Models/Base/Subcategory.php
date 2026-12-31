<?php

namespace App\Models\Base;

use App\Models\Concerns\HasLocalizedFields;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

abstract class Subcategory extends Model
{
    use HasLocalizedFields, HasUlids;

    protected $table = 'subcategories';

    protected $fillable = [
        'category_id',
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

    public function category(): BelongsTo
    {
        $model = preg_replace('/\\\\Subcategory$/', '\\\\Category', static::class);

        return $this->belongsTo($model, 'category_id');
    }

    protected function name(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->localized('name'));
    }
}
