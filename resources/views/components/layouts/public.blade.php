@props(['title' => null, 'description' => null, 'section' => null, 'subsection' => null, 'settings' => [], 'profile' => null])

@php
    $siteName = config('app.name', 'Pedro Cuomo Ghio');
    $pageTitle = $title ? "{$title} — {$siteName}" : "{$siteName} — ".__('site.meta.title_suffix');
    $metaDescription = $description ?: __('site.meta.description');
    $accent = $section?->accentVar() ?? 'var(--color-paper)';
    $locale = str_replace('_', '-', app()->getLocale());
@endphp

<!DOCTYPE html>
<html lang="{{ $locale }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#16151A">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:type" content="website">
    @vite('resources/css/app.css')
    @livewireStyles
</head>
<body class="min-h-screen bg-ink text-paper antialiased" data-section="{{ $section?->value ?? 'neutral' }}" style="--accent: {{ $accent }}">
    <a href="#contenido" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:bg-paper focus:px-4 focus:py-2 focus:text-sm focus:text-ink">
        {{ __('site.skip') }}
    </a>

    <x-site.header :section="$section" :subsection="$subsection" />

    <main id="contenido">
        {{ $slot }}
    </main>

    <x-site.footer :settings="$settings" :section="$section" :profile="$profile" />

    @livewireScripts
</body>
</html>
