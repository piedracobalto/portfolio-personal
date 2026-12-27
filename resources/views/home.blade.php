<x-layouts.public :settings="$settings">
    <section class="mx-auto max-w-[1120px] px-6 pb-8 pt-10 md:px-8 md:pb-10 md:pt-12">
        <div class="grid gap-7 md:grid-cols-12 md:items-end md:gap-8">
            <div class="md:col-span-7">
                <x-kicker class="text-ink-soft">Portfolio profesional</x-kicker>
                <h1 class="mt-4 font-serif text-[2.9rem] leading-[0.95] tracking-[-0.03em] text-ink sm:text-6xl lg:text-7xl">
                    <span class="block">Pedro</span>
                    <span class="block">Cuomo Ghio</span>
                </h1>
            </div>

            <div class="md:col-span-5 md:pb-1">
                <p class="text-base leading-relaxed text-ink-soft md:text-lg">
                    {{ $settings['home_statement'] ?? 'Música, desarrollo de software y ciencia política.' }}
                </p>
                <a href="#areas" class="mt-4 inline-flex items-center gap-2 font-mono text-[0.7rem] uppercase tracking-[0.18em] text-ink underline decoration-line underline-offset-4 transition-colors hover:decoration-ink">
                    Elegir sección <span aria-hidden="true">↓</span>
                </a>
            </div>
        </div>
    </section>

    <section id="areas" aria-labelledby="areas-title" class="border-t border-line">
        <div class="mx-auto max-w-[1120px] px-6 py-8 md:px-8 md:py-10">
            <div class="flex items-baseline justify-between gap-6">
                <h2 id="areas-title" class="font-serif text-2xl tracking-[-0.01em] text-ink md:text-3xl">
                    Elegí por dónde entrar
                </h2>
                <span class="font-mono text-[0.7rem] uppercase tracking-[0.16em] text-ink-soft" aria-hidden="true">01 — 03</span>
            </div>

            <div class="mt-5 grid gap-0 md:grid-cols-3">
                @foreach (\App\Enums\Section::cases() as $item)
                    <x-section-portal
                        :section="$item"
                        :profile="$profiles[$item->value] ?? null"
                        :index="$loop->iteration"
                    />
                @endforeach
            </div>
        </div>
    </section>

    <section aria-labelledby="featured-title" class="border-t border-line">
        <div class="mx-auto max-w-[1120px] px-6 py-16 md:px-8 md:py-20">
            <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                <div>
                    <x-kicker class="text-ink-soft">Selección</x-kicker>
                    <h2 id="featured-title" class="mt-3 font-serif text-3xl tracking-[-0.015em] text-ink md:text-4xl">
                        Trabajos destacados
                    </h2>
                </div>
                <p class="max-w-sm text-sm leading-relaxed text-ink-soft">
                    Una obra elegida por disciplina. El resto vive en cada sección.
                </p>
            </div>

            @if (count($featured))
                <div class="mt-10 grid gap-x-8 gap-y-12 md:grid-cols-2">
                    @foreach ($featured as $item)
                        <x-featured-card :section="$item['section']" :project="$item['project']" />
                    @endforeach
                </div>
            @else
                <p class="mt-10 text-ink-soft">Todavía no hay trabajos destacados.</p>
            @endif
        </div>
    </section>
</x-layouts.public>
