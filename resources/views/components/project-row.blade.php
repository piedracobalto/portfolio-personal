@props(['section', 'project', 'index' => null])

@php
    $year = $project->year ?? $project->published_at?->year;
    $kind = $project->kind;
    $role = $project->role ?? null;
@endphp

@if ($section === \App\Enums\Section::Music)
    {{-- Música: fila de repertorio sobre papel crema cálido, número itálico, título y waveform --}}
    <article class="music-row group grid gap-3 border-b border-[#3a1d0f]/15 py-6 transition-colors md:grid-cols-12 md:items-center md:gap-6">
        <div class="flex items-center gap-3 font-mono text-[0.7rem] uppercase tracking-[0.16em] text-[#3a1d0f] md:col-span-2">
            @if ($index !== null)
                <span class="font-serif text-3xl italic leading-none text-[#c2410c]" aria-hidden="true">
                    {{ str_pad((string) $index, 2, '0', STR_PAD_LEFT) }}
                </span>
            @endif
            <span>
                <span class="block text-[#9a3412]">{{ $section->kindLabel($kind) }}</span>
                @if ($year)
                    <span class="mt-1 block text-[#3a1d0f]/70">{{ $year }}</span>
                @endif
            </span>
        </div>

        <div class="md:col-span-7">
            <div class="flex flex-wrap items-center gap-x-4 gap-y-2">
                <h3 class="font-serif text-2xl italic leading-snug tracking-[-0.01em] text-[#2b140a] md:text-[1.7rem]">
                    {{ $project->title }}
                </h3>
                <x-waveform :seed="$project->slug" :bars="20" class="h-6 w-28 text-[#c2410c]" />
            </div>
            <p class="mt-2 max-w-2xl text-[0.95rem] leading-relaxed text-[#3a1d0f]/75">{{ $project->summary }}</p>
        </div>

        <div class="md:col-span-3 md:text-right">
            @if ($role)
                <p class="font-mono text-[0.7rem] leading-relaxed text-[#3a1d0f]/70">{{ $role }}</p>
            @endif
        </div>
    </article>
@elseif ($section === \App\Enums\Section::Dev)
    {{-- Desarrollo: fila de log/consola con kind key entre corchetes y prompt --}}
    <article class="group grid gap-2 border-b border-white/10 py-6 transition-colors hover:bg-(--accent)/[0.08] md:grid-cols-12 md:gap-6">
        <div class="font-mono text-[0.7rem] uppercase tracking-[0.12em] md:col-span-2">
            <p class="text-(--accent-text)">[{{ $kind }}]</p>
            @if ($year)
                <p class="mt-1 text-paper/45">{{ $year }}</p>
            @endif
        </div>

        <div class="md:col-span-7">
            <h3 class="font-serif text-2xl leading-snug tracking-[-0.02em] text-paper">
                <span class="mr-2 text-(--accent-text)" aria-hidden="true">→</span>{{ $project->title }}
            </h3>
            <p class="mt-2 max-w-2xl text-[0.95rem] leading-relaxed text-paper/65">{{ $project->summary }}</p>
        </div>

        <div class="md:col-span-3 md:text-right">
            @if ($role)
                <p class="font-mono text-[0.7rem] leading-relaxed text-paper/50">{{ $role }}</p>
            @endif
        </div>
    </article>
@else
    {{-- Ciencia Política: entrada de índice académico en Times --}}
    <article class="group grid gap-2 border-b border-white/10 py-6 transition-colors hover:bg-white/[0.025] md:grid-cols-12 md:gap-6">
        <div class="font-mono text-[0.66rem] uppercase tracking-[0.16em] md:col-span-2">
            <p class="font-bold text-(--accent-text)">{{ $section->kindLabel($kind) }}</p>
            @if ($year)
                <p class="mt-1 text-paper/45">{{ $year }}</p>
            @endif
        </div>

        <div class="md:col-span-8">
            <h3 class="font-serif text-2xl font-bold leading-snug tracking-[-0.01em] text-paper">{{ $project->title }}</h3>
            <p class="mt-2 max-w-2xl text-[0.95rem] leading-relaxed text-paper/65">{{ $project->summary }}</p>
        </div>

        <div class="md:col-span-2 md:text-right">
            @if ($role)
                <p class="font-mono text-[0.68rem] leading-relaxed text-paper/50">{{ $role }}</p>
            @endif
        </div>
    </article>
@endif
