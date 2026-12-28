<?php

use Illuminate\Support\Str;

if (! function_exists('localized_route')) {
    /**
     * Genera la URL de una ruta con el prefijo del idioma actual (es sin prefijo, en con /en).
     */
    function localized_route(string $name, mixed $parameters = [], bool $absolute = true): string
    {
        $prefix = app()->getLocale() === 'en' ? 'en.' : '';

        return route($prefix.$name, $parameters, $absolute);
    }
}

if (! function_exists('alternate_locale')) {
    function alternate_locale(): string
    {
        return app()->getLocale() === 'en' ? 'es' : 'en';
    }
}

if (! function_exists('locale_route')) {
    /**
     * URL de la página actual en el idioma indicado (para el selector ES/EN).
     */
    function locale_route(string $locale): string
    {
        $route = request()->route();
        $name = $route?->getName() ?? 'home';
        $base = Str::startsWith($name, 'en.') ? Str::after($name, 'en.') : $name;
        $parameters = $route?->parameters() ?? [];

        return route(($locale === 'en' ? 'en.' : '').$base, $parameters);
    }
}
