<x-layouts.public
    :title="$section->label()"
    :description="$profile?->summary"
    :section="$section"
    :settings="$settings"
>
    <x-section-profile :section="$section" :profile="$profile" />

    <section id="obras" aria-labelledby="obras-title">
        <div class="mx-auto max-w-[1120px] px-6 py-14 md:px-8 md:py-20">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <x-kicker class="text-(--accent)">Índice</x-kicker>
                    <h2 id="obras-title" class="mt-3 font-serif text-3xl tracking-[-0.015em] text-ink md:text-4xl">
                        {{ $section === \App\Enums\Section::Politics ? 'Investigaciones y proyectos' : 'Obras y proyectos' }}
                    </h2>
                </div>

                <p class="font-mono text-[0.7rem] uppercase tracking-[0.16em] text-ink-soft">
                    {{ str_pad((string) $projects->count(), 2, '0', STR_PAD_LEFT) }}
                    {{ $projects->count() === 1 ? 'publicado' : 'publicados' }}
                </p>
            </div>

            <div class="mt-10 border-t border-line">
                @forelse ($projects as $project)
                    <x-project-row :section="$section" :project="$project" />
                @empty
                    <p class="py-10 text-ink-soft">Todavía no hay contenido publicado en esta sección.</p>
                @endforelse
            </div>
        </div>
    </section>
</x-layouts.public>
