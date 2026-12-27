@props(['section', 'profile' => null, 'index' => 1])

@php
    $kinds = array_values($section->kinds());
@endphp

<a href="{{ route('sections.show', $section->slug()) }}"
   style="--accent: {{ $section->accentVar() }}"
   @class([
       'group flex flex-col border-t-2 border-t-(--accent) py-7 transition-colors hover:bg-(--accent)/[0.035] md:min-h-[23rem] md:border-l md:border-l-line md:px-6 md:py-7',
       'md:border-l-0 md:pl-0' => $index === 1,
       'md:pr-0' => $index === 3,
   ])>
    <div class="flex items-start justify-between gap-4">
        <span class="font-mono text-[0.7rem] uppercase tracking-[0.2em] text-(--accent)">
            {{ $section->shortLabel() }}
        </span>
        <span class="font-serif text-2xl leading-none text-(--accent)" aria-hidden="true">
            {{ str_pad((string) $index, 2, '0', STR_PAD_LEFT) }}
        </span>
    </div>

    <h3 class="mt-6 font-serif text-4xl leading-[1.02] tracking-[-0.02em] text-ink lg:text-[2.5rem]">
        {{ $section->label() }}
    </h3>

    @if ($profile?->headline)
        <p class="mt-4 font-serif text-xl leading-snug text-ink">{{ $profile->headline }}</p>
    @endif

    @if ($profile?->summary)
        <p class="mt-3 text-[0.95rem] leading-relaxed text-ink-soft">{{ $profile->summary }}</p>
    @endif

    <div class="mt-auto pt-6">
        <ul class="flex flex-wrap items-center gap-x-2 gap-y-1 font-mono text-[0.65rem] uppercase tracking-[0.14em] text-ink-soft">
            @foreach ($kinds as $kind)
                <li>{{ $kind }}@if (! $loop->last)<span class="ml-2 text-ink-soft/40" aria-hidden="true">/</span>@endif</li>
            @endforeach
        </ul>

        <span class="mt-4 inline-flex items-center gap-2 font-mono text-[0.72rem] uppercase tracking-[0.18em] text-(--accent)">
            Entrar <span aria-hidden="true" class="inline-block transition-transform group-hover:translate-x-1">→</span>
        </span>
    </div>
</a>
