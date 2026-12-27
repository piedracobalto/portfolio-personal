<x-layouts.gate>
    {{-- Intro de carga (solo CSS; se oculta con prefers-reduced-motion) --}}
    <div class="gate-preloader" aria-hidden="true">
        <div class="gate-preloader__brand">
            <span class="font-serif text-2xl tracking-[-0.01em] text-paper sm:text-3xl">Pedro Cuomo Ghio</span>
            <span class="gate-preloader__bars"><i></i><i></i><i></i></span>
        </div>
        <div class="gate-preloader__slabs">
            <span></span><span></span><span></span>
        </div>
    </div>

    <main class="gate flex min-h-svh flex-col">
        <header class="gate-reveal flex items-center justify-between gap-6 px-5 py-5 md:px-8 md:py-6" style="--reveal-delay: 1250ms">
            <h1 class="font-serif text-2xl leading-none tracking-[-0.015em] text-paper sm:text-3xl">
                Pedro Cuomo Ghio
            </h1>
            <p class="hidden font-mono text-[0.66rem] uppercase tracking-[0.22em] text-paper/45 sm:block">
                Tres oficios · tres caminos
            </p>
        </header>

        <nav aria-label="Secciones" class="gate-paths px-4 pb-4 md:px-6 md:pb-6">
            @foreach (\App\Enums\Section::cases() as $section)
                <a href="{{ route('sections.show', $section->slug()) }}"
                   data-section="{{ $section->value }}"
                   style="--accent: {{ $section->accentVar() }}; --reveal-delay: {{ 1330 + $loop->index * 110 }}ms"
                   class="path-panel gate-reveal group relative flex min-h-[15rem] flex-col justify-between overflow-hidden p-6 text-paper focus-visible:outline-paper md:min-h-0 md:p-8">
                    <span class="path-panel__sweep" aria-hidden="true"></span>

                    @if ($section === \App\Enums\Section::Music)
                        <svg class="path-panel__motif path-panel__motif--waves pointer-events-none absolute -bottom-2 -left-[6%] h-44 w-[112%] text-(--accent-text)"
                             viewBox="0 0 400 160" preserveAspectRatio="none" fill="none" stroke="currentColor" aria-hidden="true">
                            <path d="M-10 92 C 45 28, 95 142, 155 80 S 265 18, 325 96 S 395 132, 430 60" stroke-width="1.6" />
                            <path d="M-10 112 C 50 58, 100 160, 165 100 S 275 44, 335 116 S 400 146, 440 86" stroke-width="1" opacity="0.55" />
                            <path d="M-10 70 C 35 8, 88 122, 142 60 S 252 -2, 312 76 S 382 112, 422 42" stroke-width="1" opacity="0.35" />
                        </svg>
                    @elseif ($section === \App\Enums\Section::Dev)
                        <span class="path-panel__motif path-panel__motif--glyph pointer-events-none absolute -bottom-5 right-3 select-none font-mono text-[7.5rem] font-medium leading-none tracking-[-0.08em] text-(--accent-text) md:text-[8.5rem]" aria-hidden="true">&gt;_</span>
                    @else
                        <span class="path-panel__motif path-panel__motif--glyph pointer-events-none absolute -bottom-10 right-2 select-none font-serif text-[11rem] font-bold leading-none text-(--accent-text) md:text-[12.5rem]" aria-hidden="true">§</span>
                    @endif

                    <span class="relative z-10 flex items-start justify-between gap-4">
                        <span class="option-tile__icon">
                            <x-section-icon :section="$section" />
                        </span>
                        <span class="path-panel__arrow inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-white/20 font-mono text-base leading-none" aria-hidden="true">→</span>
                    </span>

                    <span class="relative z-10 mt-auto block pt-14">
                        <span class="path-panel__label block font-serif">{{ $section->shortLabel() }}</span>
                        <span class="path-panel__tagline mt-3 block max-w-sm text-[0.95rem] leading-relaxed text-paper/70">
                            {{ $section->tagline() }}
                        </span>
                    </span>
                </a>
            @endforeach
        </nav>
    </main>
</x-layouts.gate>
