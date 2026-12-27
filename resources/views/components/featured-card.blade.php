@props(['section', 'project'])

<article style="--accent: {{ $section->accentVar() }}" class="flex h-full flex-col border-t-2 border-(--accent) pt-5">
    <div class="flex items-center justify-between gap-4 font-mono text-[0.68rem] uppercase tracking-[0.18em]">
        <span class="text-(--accent)">{{ $section->shortLabel() }} · {{ $section->kindLabel($project->kind) }}</span>
        @if ($project->year)
            <span class="text-ink-soft">{{ $project->year }}</span>
        @endif
    </div>

    <h3 class="mt-4 font-serif text-2xl leading-tight tracking-[-0.01em] text-ink md:text-[1.7rem]">
        {{ $project->title }}
    </h3>

    <p class="mt-3 text-[0.95rem] leading-relaxed text-ink-soft">{{ $project->summary }}</p>

    <div class="mt-auto pt-6">
        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-line pt-4">
            @if ($project->role)
                <span class="font-mono text-[0.7rem] text-ink-soft">{{ $project->role }}</span>
            @endif

            <a href="{{ route('sections.show', $section->slug()) }}#obras"
               class="font-mono text-[0.7rem] uppercase tracking-[0.16em] text-(--accent) underline decoration-(--accent)/30 underline-offset-4 hover:decoration-(--accent)">
                Ver en {{ $section->shortLabel() }} <span aria-hidden="true">→</span>
            </a>
        </div>
    </div>
</article>
