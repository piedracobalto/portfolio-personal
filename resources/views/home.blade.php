<x-layouts.gate>
    <main class="flex min-h-svh flex-col items-center justify-center px-6 py-12">
        <h1 class="font-serif text-xl leading-none tracking-[-0.01em] text-paper/80">
            Pedro Cuomo Ghio
        </h1>

        <nav aria-label="Secciones" class="mt-10 grid w-full max-w-5xl gap-4 md:mt-12 md:grid-cols-3">
            @foreach (\App\Enums\Section::cases() as $section)
                <a href="{{ route('sections.show', $section->slug()) }}"
                   data-section="{{ $section->value }}"
                   style="--accent: {{ $section->accentVar() }}"
                   class="option-tile group relative flex min-h-[12.5rem] flex-col justify-between overflow-hidden p-6 text-paper focus-visible:outline-paper md:min-h-[15rem] lg:p-7">
                    <span class="option-tile__sweep" aria-hidden="true"></span>

                    <span class="relative z-10 flex items-start justify-between">
                        <span class="option-tile__icon inline-flex">
                            <x-section-icon :section="$section" class="h-8 w-8" />
                        </span>
                        <span class="font-mono text-[0.68rem] uppercase tracking-[0.2em] text-paper/50">
                            {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                        </span>
                    </span>

                    <span class="relative z-10 flex items-end justify-between gap-3">
                        <span class="font-serif text-2xl leading-[1.05] tracking-[-0.01em] lg:text-[1.75rem]">
                            {{ $section->shortLabel() }}
                        </span>
                        <span class="option-tile__arrow shrink-0 font-mono text-lg leading-none" aria-hidden="true">→</span>
                    </span>
                </a>
            @endforeach
        </nav>
    </main>
</x-layouts.gate>
