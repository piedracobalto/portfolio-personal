@props(['title' => null, 'description' => null])

@php
    $siteName = config('app.name', 'Pedro Cuomo Ghio');
    $pageTitle = $title ? "{$title} — {$siteName}" : "{$siteName} — ".__('site.meta.title_suffix');
    $metaDescription = $description ?: __('site.meta.description');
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
<body class="min-h-svh bg-ink text-paper antialiased" style="--accent: var(--color-paper)">
    {{ $slot }}

    @livewireScripts
</body>
</html>
