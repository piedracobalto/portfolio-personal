@php
    $countLabel = str_pad((string) $items->count(), 2, '0', STR_PAD_LEFT).' '.($items->count() === 1 ? 'publicado' : 'publicados');
@endphp

@if ($section === \App\Enums\Section::Music)
    <header class="music-hero relative overflow-hidden surface-tinted border-b border-white/10">
        <div class="music-hero__halo" aria-hidden="true"></div>
        <x-waveform :seed="$activeSubsection['label']" :bars="34" class="music-wave-live pointer-events-none absolute -bottom-2 right-4 hidden h-24 w-64 text-[#ffb26b] opacity-45 md:flex" />
        <div class="relative z-10 mx-auto flex max-w-[1120px] flex-wrap items-end justify-between gap-4 px-6 pb-12 pt-14 md:px-8 md:pb-14 md:pt-20">
            <div>
                <div class="flex flex-wrap items-center gap-3">
                    <x-kicker class="text-[#ffb26b]">{{ $section->label() }}</x-kicker>
                    <span class="music-badge">Lado B · {{ $activeSubsection['label'] }}</span>
                </div>
                <h1 class="mt-5 font-serif text-5xl italic leading-none tracking-[-0.01em] text-[#fff1e6] sm:text-6xl">
                    {{ $activeSubsection['label'] }}
                </h1>
            </div>
            <p class="font-mono text-[0.7rem] uppercase tracking-[0.16em] text-[#fff1e6]/60">{{ $countLabel }}</p>
        </div>
    </header>
@elseif ($section === \App\Enums\Section::Dev)
    <header class="border-b border-white/10">
        <div class="mx-auto max-w-[1120px] px-6 py-10 md:px-8 md:py-14">
            <div class="dev-terminal surface-tinted overflow-hidden border border-white/10">
                <x-terminal-bar :path="'~/desarrollo/'.\Illuminate\Support\Str::slug($activeSubsection['label']).'/'" />
                <div class="flex flex-wrap items-end justify-between gap-4 px-6 py-8 md:px-10 md:py-10">
                    <div>
                        <x-kicker class="text-(--accent-text)">{{ $section->label() }}</x-kicker>
                        <h1 class="mt-3 font-serif text-4xl leading-[1.06] tracking-[-0.04em] text-paper sm:text-5xl">
                            {{ $activeSubsection['label'] }}
                        </h1>
                    </div>
                    <p class="font-mono text-[0.7rem] uppercase tracking-[0.16em] text-paper/50">{{ $countLabel }}</p>
                </div>
            </div>
        </div>
    </header>
@else
    <header class="surface-tinted border-b border-white/10">
        <div class="mx-auto max-w-[1120px] px-6 pb-12 pt-14 md:px-8 md:pb-14 md:pt-20">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2.5 text-(--accent-text)">
                        <x-section-icon :section="$section" class="h-5 w-5" />
                        <x-kicker class="text-(--accent-text)">{{ $section->label() }}</x-kicker>
                    </div>
                    <h1 class="mt-5 font-serif text-3xl leading-[1.04] tracking-[-0.02em] text-paper sm:text-4xl lg:text-5xl">
                        {{ $activeSubsection['label'] }}
                    </h1>
                </div>
                <p class="font-mono text-[0.7rem] uppercase tracking-[0.16em] text-paper/50">{{ $countLabel }}</p>
            </div>
            <div class="mt-8 border-t-[3px] border-double border-white/25" aria-hidden="true"></div>
        </div>
    </header>
@endif
