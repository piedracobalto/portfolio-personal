@php
    $isMusic = $section === \App\Enums\Section::Music;
@endphp

<x-layouts.public
    :title="$pageTitle"
    :description="$profile?->summary"
    :section="$section"
    :subsection="$activeSubsectionSlug"
    :settings="$settings"
    :profile="$profile"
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

    <section id="obras" @class(['music-works' => $isMusic]) @if (! $activeSubsection) aria-labelledby="obras-title" @endif>
        <div class="mx-auto max-w-[1120px] px-6 py-14 md:px-8 md:py-20">
            @if (! $activeSubsection)
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <x-kicker class="{{ $isMusic ? 'text-[#9a3412]' : 'text-(--accent-text)' }}">{{ __('site.section.index') }}</x-kicker>
                        <h2 id="obras-title" @class([
                            'mt-3 font-serif text-3xl tracking-[-0.015em] md:text-4xl',
                            'text-[#2b140a]' => $isMusic,
                            'text-paper' => ! $isMusic,
                        ])>
                            {{ $worksHeading }}
                        </h2>
                        @if ($isMusic)
                            <x-waveform :seed="$worksHeading" :bars="30" class="music-wave-live mt-4 h-6 w-40 text-[#c2410c]" />
                        @endif
                    </div>

                    <p class="font-mono text-[0.7rem] uppercase tracking-[0.16em] {{ $isMusic ? 'text-[#3a1d0f]/70' : 'text-paper/50' }}">
                        {{ str_pad((string) $items->count(), 2, '0', STR_PAD_LEFT) }}
                        {{ $items->count() === 1 ? __('site.section.published_one') : __('site.section.published_other') }}
                    </p>
                </div>
            @endif

            <div @class([
                'border-t',
                'border-[#3a1d0f]/15' => $isMusic,
                'border-white/10' => ! $isMusic,
                'mt-10' => ! $activeSubsection,
            ])>
                @forelse ($items as $item)
                    <x-project-row :section="$section" :project="$item" :index="$loop->iteration" />
                @empty
                    <p class="py-10 {{ $isMusic ? 'text-[#3a1d0f]/70' : 'text-paper/55' }}">{{ __('site.section.empty') }}</p>
                @endforelse
            </div>
        </div>
    </section>
</x-layouts.public>
