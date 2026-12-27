@props(['section', 'project'])

<article class="grid gap-2 border-b border-line py-6 md:grid-cols-12 md:gap-6">
    <div class="font-mono text-[0.7rem] uppercase tracking-[0.16em] md:col-span-2">
        <p class="text-(--accent)">{{ $section->kindLabel($project->kind) }}</p>
        @if ($project->year)
            <p class="mt-1 text-ink-soft">{{ $project->year }}</p>
        @endif
    </div>

    <div class="md:col-span-7">
        <h3 class="font-serif text-2xl leading-snug tracking-[-0.01em] text-ink">{{ $project->title }}</h3>
        <p class="mt-2 max-w-2xl text-[0.95rem] leading-relaxed text-ink-soft">{{ $project->summary }}</p>
    </div>

    <div class="md:col-span-3 md:text-right">
        @if ($project->role)
            <p class="font-mono text-[0.7rem] leading-relaxed text-ink-soft">{{ $project->role }}</p>
        @endif
    </div>
</article>
