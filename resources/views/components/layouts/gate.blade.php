@props(['title' => null, 'description' => null])

@php
    $siteName = config('app.name', 'Pedro Cuomo Ghio');
    $pageTitle = $title ? "{$title} — {$siteName}" : "{$siteName} — Música, desarrollo y ciencia política";
    $metaDescription = $description ?: 'Portfolio profesional de Pedro Cuomo Ghio: música y producción, desarrollo de software y ciencia política.';
@endphp

<!DOCTYPE html>
<html lang="es">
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
