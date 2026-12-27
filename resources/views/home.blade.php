<x-layouts.public :settings="$settings">
    <section class="mx-auto max-w-[1120px] px-6 pb-14 pt-16 md:px-8 md:pb-20 md:pt-24">
        <div class="grid gap-10 md:grid-cols-12 md:items-end md:gap-8">
            <div class="md:col-span-8">
                <x-kicker class="text-ink-soft">Portfolio profesional</x-kicker>
                <h1 class="mt-5 font-serif text-[3.25rem] leading-[0.96] tracking-[-0.03em] text-ink sm:text-7xl lg:text-[5.5rem]">
                    <span class="block">Pedro</span>
                    <span class="block">Cuomo Ghio</span>
                </h1>
            </div>

            <div class="md:col-span-4 md:pb-2">
                <p class="text-lg leading-relaxed text-ink-soft">
                    {{ $settings['home_statement'] ?? 'Música, desarrollo de software y ciencia política.' }}
                </p>
                <a href="#areas" class="mt-6 inline-flex items-center gap-2 border-b border-ink pb-1 font-mono text-[0.7rem] uppercase tracking-[0.18em] text-ink transition-colors hover:border-ink-soft hover:text-ink-soft">
                    Recorrer el portfolio <span aria-hidden="true">↓</span>
                </a>
            </div>
        </div>
    </section>

    <section id="areas" aria-labelledby="areas-title" class="border-t border-line">
        <div class="mx-auto max-w-[1120px] px-6 py-16 md:px-8 md:py-20">
            <div class="flex items-baseline justify-between gap-6">
                <h2 id="areas-title" class="font-mono text-[0.7rem] uppercase tracking-[0.2em] text-ink-soft">
                    Tres oficios, tres miradas
                </h2>
                <span class="font-mono text-[0.7rem] uppercase tracking-[0.16em] text-ink-soft" aria-hidden="true">01 — 03</span>
            </div>

            <div class="mt-8 border-t border-line">
                @foreach (\App\Enums\Section::cases() as $item)
                    <x-profile-teaser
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
