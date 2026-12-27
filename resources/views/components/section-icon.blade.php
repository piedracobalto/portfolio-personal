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
        {{-- Mesa redonda en rosca: seis personas (un color cada una) y acuerdo central --}}
        <path fill="currentColor" fill-opacity="0.14" fill-rule="evenodd" d="M20 9a11 11 0 1 1 0 22 11 11 0 1 1 0-22Zm0 5.6a5.4 5.4 0 1 0 0 10.8 5.4 5.4 0 1 0 0-10.8Z" />
        <g stroke="none">
            <circle class="politics-party-1" cx="20" cy="5.8" r="2.1" />
            <circle class="politics-party-2" cx="32.3" cy="12.9" r="2.1" />
            <circle class="politics-party-3" cx="32.3" cy="27.1" r="2.1" />
            <circle class="politics-party-4" cx="20" cy="34.2" r="2.1" />
            <circle class="politics-party-5" cx="7.7" cy="27.1" r="2.1" />
            <circle class="politics-party-6" cx="7.7" cy="12.9" r="2.1" />
        </g>
        <path class="politics-agreement" d="M20 16.7 23.3 20 20 23.3 16.7 20Z" stroke="none" />
    @endif
</svg>
