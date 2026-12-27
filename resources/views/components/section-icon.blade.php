@props(['section'])

<svg {{ $attributes->merge(['class' => 'h-8 w-8']) }}
     viewBox="0 0 40 40"
     fill="none"
     stroke="currentColor"
     stroke-width="1.9"
     stroke-linecap="round"
     stroke-linejoin="round"
     aria-hidden="true"
>
    @if ($section === \App\Enums\Section::Music)
        {{-- Onda de audio: barras de una mezcla --}}
        <path d="M7 17v6" />
        <path d="M12 12v16" />
        <path d="M17 6.5v27" />
        <path d="M22 14v12" />
        <path d="M27 10v20" />
        <path d="M32 15.5v9" />
    @elseif ($section === \App\Enums\Section::Dev)
        {{-- Ventana de terminal con prompt y cursor --}}
        <rect x="4.5" y="7.5" width="31" height="25" rx="4.5" />
        <path d="M4.5 14.5h31" />
        <circle cx="9" cy="11" r="1" fill="currentColor" stroke="none" />
        <circle cx="12.5" cy="11" r="1" fill="currentColor" stroke="none" />
        <circle cx="16" cy="11" r="1" fill="currentColor" stroke="none" />
        <path d="m11 18.5 4 4-4 4" />
        <path d="M18.5 26.5h5" />
    @else
        {{-- Edificio institucional: frontón, columnas y basa --}}
        <path d="M5 14.5 20 6l15 8.5" />
        <path d="M8.5 14.5h23" />
        <path d="M11 18.5v11" />
        <path d="M16.7 18.5v11" />
        <path d="M23.3 18.5v11" />
        <path d="M29 18.5v11" />
        <path d="M7 33h26" />
        <circle cx="20" cy="11.4" r="1.2" fill="currentColor" stroke="none" />
    @endif
</svg>
