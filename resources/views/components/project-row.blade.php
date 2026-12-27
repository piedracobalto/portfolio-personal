@props(['section', 'project'])

@php
    $year = $project->year ?? $project->published_at?->year;
@endphp

<article class="grid gap-2 border-b border-white/10 py-6 transition-colors hover:bg-white/[0.025] md:grid-cols-12 md:gap-6">
    <div class="font-mono text-[0.7rem] uppercase tracking-[0.16em] md:col-span-2">
        <p class="text-(--accent-text)">{{ $section->kindLabel($project->kind) }}</p>
        @if ($year)
            <p class="mt-1 text-paper/45">{{ $year }}</p>
        @endif
    </div>

    <div class="md:col-span-7">
        <h3 class="font-serif text-2xl leading-snug tracking-[-0.01em] text-paper">{{ $project->title }}</h3>
        <p class="mt-2 max-w-2xl text-[0.95rem] leading-relaxed text-paper/65">{{ $project->summary }}</p>
    </div>

    <div class="md:col-span-3 md:text-right">
        @if ($project->role ?? null)
            <p class="font-mono text-[0.7rem] leading-relaxed text-paper/50">{{ $project->role }}</p>
        @endif
    </div>
</article>
