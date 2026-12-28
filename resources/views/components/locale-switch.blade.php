@php
    $current = app()->getLocale();
@endphp

<nav {{ $attributes->merge(['class' => 'flex items-center gap-2 font-mono text-[0.68rem] uppercase tracking-[0.16em]']) }} aria-label="{{ __('site.locale.label') }}">
    @foreach (['es' => 'ES', 'en' => 'EN'] as $locale => $label)
        @if (! $loop->first)
            <span class="text-paper/25" aria-hidden="true">/</span>
        @endif

        @if ($locale === $current)
            <span aria-current="true" class="text-(--accent-text) underline decoration-2 underline-offset-[5px]">{{ $label }}</span>
        @else
            <a href="{{ locale_route($locale) }}" hreflang="{{ $locale }}" lang="{{ $locale }}" class="text-paper/50 transition-colors hover:text-paper">{{ $label }}</a>
        @endif
    @endforeach
</nav>
