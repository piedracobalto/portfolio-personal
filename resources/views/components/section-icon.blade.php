@props(['section'])

<svg {{ $attributes->merge(['class' => 'h-8 w-8']) }}
     viewBox="0 0 24 24"
     fill="none"
     stroke="currentColor"
     stroke-width="1.5"
     stroke-linecap="round"
     stroke-linejoin="round"
     aria-hidden="true"
>
    @if ($section === \App\Enums\Section::Music)
        {{-- Nota musical --}}
        <path d="M9 18V5l12-2v13" />
        <circle cx="6" cy="18" r="3" />
        <circle cx="18" cy="16" r="3" />
    @elseif ($section === \App\Enums\Section::Dev)
        {{-- Terminal / consola --}}
        <path d="m4 17 6-6-6-6" />
        <path d="M12 19h8" />
    @else
        {{-- Edificio institucional --}}
        <path d="M3 22h18" />
        <path d="M6 18v-7" />
        <path d="M10 18v-7" />
        <path d="M14 18v-7" />
        <path d="M18 18v-7" />
        <path d="m12 2 9 5H3Z" />
    @endif
</svg>
