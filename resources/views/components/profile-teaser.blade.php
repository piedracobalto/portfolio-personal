@props(['section', 'profile' => null, 'index' => 1])

@php
    $headline = $profile?->headline ?? $section->label();
    $summary = $profile?->summary;
@endphp

<a href="{{ route('sections.show', $section->slug()) }}"
   style="--accent: {{ $section->accentVar() }}"
   class="group -mx-4 grid gap-3 border-b border-line px-4 py-8 transition-colors hover:bg-black/[0.025] md:grid-cols-12 md:gap-6 md:py-10">
    <span class="font-mono text-xs text-ink-soft md:col-span-1 md:pt-1">
        {{ str_pad((string) $index, 2, '0', STR_PAD_LEFT) }}
    </span>

    <div class="md:col-span-8">
        <p class="font-mono text-[0.7rem] uppercase tracking-[0.2em] text-(--accent)">
            {{ $section->shortLabel() }}
        </p>
        <h3 class="mt-3 font-serif text-3xl leading-[1.08] tracking-[-0.015em] text-ink decoration-(--accent) decoration-2 underline-offset-[6px] group-hover:underline md:text-4xl">
            {{ $headline }}
        </h3>
        @if ($summary)
            <p class="mt-4 max-w-2xl text-base leading-relaxed text-ink-soft">{{ $summary }}</p>
        @endif
    </div>

    <div class="flex items-start md:col-span-3 md:justify-end">
        <span class="font-mono text-[0.7rem] uppercase tracking-[0.18em] text-(--accent)">
            Explorar <span aria-hidden="true" class="inline-block transition-transform group-hover:translate-x-1">→</span>
        </span>
    </div>
</a>
