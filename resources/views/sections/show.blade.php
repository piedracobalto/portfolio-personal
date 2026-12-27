<x-layouts.public
    :title="$pageTitle"
    :description="$profile?->summary"
    :section="$section"
    :subsection="$activeSubsectionSlug"
    :settings="$settings"
>
    @if ($activeSubsection)
        @include('sections.partials.subsection-hero', [
            'section' => $section,
            'activeSubsection' => $activeSubsection,
            'items' => $items,
        ])
    @elseif ($section === \App\Enums\Section::Music)
        @include('sections.partials.hero-music', ['section' => $section, 'profile' => $profile])
    @elseif ($section === \App\Enums\Section::Dev)
        @include('sections.partials.hero-dev', ['section' => $section, 'profile' => $profile])
    @else
        @include('sections.partials.hero-politics', ['section' => $section, 'profile' => $profile])
    @endif

    <section id="obras" @if (! $activeSubsection) aria-labelledby="obras-title" @endif>
        <div class="mx-auto max-w-[1120px] px-6 py-14 md:px-8 md:py-20">
            @if (! $activeSubsection)
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <x-kicker class="text-(--accent-text)">Índice</x-kicker>
                        <h2 id="obras-title" class="mt-3 font-serif text-3xl tracking-[-0.015em] text-paper md:text-4xl">
                            {{ $worksHeading }}
                        </h2>
                    </div>

                    <p class="font-mono text-[0.7rem] uppercase tracking-[0.16em] text-paper/50">
                        {{ str_pad((string) $items->count(), 2, '0', STR_PAD_LEFT) }}
                        {{ $items->count() === 1 ? 'publicado' : 'publicados' }}
                    </p>
                </div>
            @endif

            <div @class(['border-t border-white/10', 'mt-10' => ! $activeSubsection])>
                @forelse ($items as $item)
                    <x-project-row :section="$section" :project="$item" :index="$loop->iteration" />
                @empty
                    <p class="py-10 text-paper/55">Todavía no hay contenido publicado en esta sección.</p>
                @endforelse
            </div>
        </div>
    </section>
</x-layouts.public>
