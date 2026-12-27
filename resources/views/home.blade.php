<x-layouts.gate>
    <main class="flex min-h-svh flex-col items-center justify-center px-6 py-12">
        <h1 class="font-serif text-xl leading-none tracking-[-0.01em] text-paper/80">
            Pedro Cuomo Ghio
        </h1>

        <nav aria-label="Secciones" class="mt-10 flex w-full max-w-sm flex-col gap-3">
            @foreach (\App\Enums\Section::cases() as $section)
                <a href="{{ route('sections.show', $section->slug()) }}"
                   data-section="{{ $section->value }}"
                   style="--accent: {{ $section->accentVar() }}"
                   class="group flex items-center justify-between bg-(--accent) px-6 py-4 text-paper transition-[filter] hover:brightness-110 focus-visible:outline-paper">
                    <span class="font-serif text-2xl leading-none tracking-[-0.01em]">{{ $section->shortLabel() }}</span>
                    <span aria-hidden="true" class="font-mono text-lg leading-none transition-transform group-hover:translate-x-1">→</span>
                </a>
            @endforeach
        </nav>
    </main>
</x-layouts.gate>
