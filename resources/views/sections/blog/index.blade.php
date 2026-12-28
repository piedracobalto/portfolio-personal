@php
    $isMusic = $section === \App\Enums\Section::Music;
    $blogBaseUrl = localized_route('sections.subsection', [$section->slug(), 'blog']);
@endphp

<x-layouts.public
    :title="$pageTitle"
    :description="$profile?->summary"
    :section="$section"
    :subsection="$activeSubsectionSlug"
    :settings="$settings"
    :profile="$profile"
>
    @include('sections.partials.subsection-hero', [
        'section' => $section,
        'activeSubsection' => $activeSubsection,
        'items' => $items,
    ])

    <section id="blog" @class(['music-works' => $isMusic]) aria-labelledby="blog-title">
        <div class="mx-auto max-w-[1120px] px-6 py-14 md:px-8 md:py-20">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <x-kicker class="{{ $isMusic ? 'text-[#9a3412]' : 'text-(--accent-text)' }}">{{ $activeSubsection['label'] }}</x-kicker>
                    <h2 id="blog-title" @class([
                        'mt-3 font-serif text-3xl tracking-[-0.015em] md:text-4xl',
                        'text-[#2b140a]' => $isMusic,
                        'text-paper' => ! $isMusic,
                    ])>
                        {{ $activeSubsection['label'] }}
                    </h2>
                </div>

                @if ($topics !== [])
                    <nav aria-label="{{ __('site.blog.all_topics') }}" class="flex flex-wrap gap-2">
                        <a href="{{ $blogBaseUrl }}"
                           @class([
                               'border px-3 py-1.5 font-mono text-[0.68rem] uppercase tracking-[0.12em] transition-colors',
                               'border-[#9a3412] text-[#9a3412]' => $isMusic && $activeTopic === null,
                               'border-[#3a1d0f]/25 text-[#3a1d0f]/70 hover:border-[#9a3412] hover:text-[#9a3412]' => $isMusic && $activeTopic !== null,
                               'border-(--accent-text) text-(--accent-text)' => ! $isMusic && $activeTopic === null,
                               'border-white/15 text-paper/60 hover:border-(--accent-text) hover:text-(--accent-text)' => ! $isMusic && $activeTopic !== null,
                           ])
                           @if ($activeTopic === null) aria-current="page" @endif
                        >{{ __('site.blog.all_topics') }}</a>

                        @foreach ($topics as $topic)
                            <a href="{{ $blogBaseUrl.'?topic='.urlencode($topic) }}"
                               @class([
                                   'border px-3 py-1.5 font-mono text-[0.68rem] uppercase tracking-[0.12em] transition-colors',
                                   'border-[#9a3412] text-[#9a3412]' => $isMusic && $activeTopic === $topic,
                                   'border-[#3a1d0f]/25 text-[#3a1d0f]/70 hover:border-[#9a3412] hover:text-[#9a3412]' => $isMusic && $activeTopic !== $topic,
                                   'border-(--accent-text) text-(--accent-text)' => ! $isMusic && $activeTopic === $topic,
                                   'border-white/15 text-paper/60 hover:border-(--accent-text) hover:text-(--accent-text)' => ! $isMusic && $activeTopic !== $topic,
                               ])
                               @if ($activeTopic === $topic) aria-current="page" @endif
                            >{{ $section->topicLabel($topic) }}</a>
                        @endforeach
                    </nav>
                @endif
            </div>

            <div @class([
                'border-t',
                'border-[#3a1d0f]/15' => $isMusic,
                'border-white/10' => ! $isMusic,
                'mt-10',
            ])>
                @forelse ($items as $post)
                    <x-post-row :section="$section" :post="$post" />
                @empty
                    <p class="py-10 {{ $isMusic ? 'text-[#3a1d0f]/70' : 'text-paper/55' }}">{{ __('site.blog.empty') }}</p>
                @endforelse
            </div>
        </div>
    </section>
</x-layouts.public>
