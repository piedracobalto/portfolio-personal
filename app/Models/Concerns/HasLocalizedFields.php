<?php

namespace App\Models\Concerns;

/**
 * Campos traducidos al inglés en columnas `*_en`; el español vive en la columna base.
 * Si la traducción inglesa está vacía se cae al español.
 */
trait HasLocalizedFields
{
    public function localized(string $field): ?string
    {
        $locale = app()->getLocale();

        if ($locale !== 'es') {
            $translated = $this->attributes["{$field}_{$locale}"] ?? null;

            if (filled($translated)) {
                return (string) $translated;
            }
        }

        $value = $this->attributes[$field] ?? null;

        return $value === null ? null : (string) $value;
    }
}
