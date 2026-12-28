@php
    $dateFormat = app()->getLocale() === 'en' ? 'F j, Y' : 'j \\d\\e F \\d\\e Y';
    $date = $post->published_at?->copy()->locale(app()->getLocale())->translatedFormat($dateFormat) ?? '';
    $backUrl = localized_route('sections.subsection', [$section->slug(), 'blog']);
@endphp

<x-layouts.public
    :title="$post->title"
    :description="$post->summary"
    :section="$section"
    :subsection="'blog'"
    :settings="$settings"
    :profile="$profile"
>
    <article>
        <header class="surface-tinted border-b border-white/10">
            <div class="mx-auto max-w-[820px] px-6 pb-12 pt-12 md:px-8 md:pb-16 md:pt-16">
                <div class="flex items-center gap-2.5 text-(--accent-text)">
                    <x-section-icon :section="$section" class="h-5 w-5" />
                    <x-kicker class="text-(--accent-text)">{{ $section->label() }} · {{ $section->topicLabel($post->topic) }}</x-kicker>
                </div>

                <h1 class="mt-5 font-serif text-4xl leading-[1.06] tracking-[-0.02em] text-paper sm:text-5xl">
                    {{ $post->title }}
                </h1>

                <p class="mt-5 max-w-2xl text-lg leading-relaxed text-paper/70">{{ $post->summary }}</p>

                <p class="mt-6 font-mono text-[0.68rem] uppercase tracking-[0.16em] text-paper/45">
                    {{ $date }} · {{ __('site.blog.by') }} · {{ __('site.blog.read_time', ['minutes' => $post->readingMinutes()]) }}
                </p>
            </div>
        </header>

        <div class="mx-auto max-w-[820px] px-6 py-12 md:px-8 md:py-16">
            <div class="prose-editorial">
                {!! $post->renderedBody() !!}
            </div>

            <div class="mt-12 border-t border-white/10 pt-6">
                <a href="{{ $backUrl }}" class="font-mono text-sm text-(--accent-text) underline decoration-1 underline-offset-4 transition-colors hover:text-paper">
                    <span aria-hidden="true">←</span> {{ __('site.blog.back') }}
                </a>
            </div>

            @if ($related->isNotEmpty())
                <aside class="mt-14 border-t border-white/10 pt-8" aria-labelledby="related-title">
                    <h2 id="related-title" class="font-mono text-[0.7rem] uppercase tracking-[0.18em] text-(--accent-text)">
                        {{ __('site.blog.more') }} · {{ $section->label() }}
                    </h2>
                    <div class="mt-4">
                        @foreach ($related as $relatedPost)
                            <x-post-row :section="$section" :post="$relatedPost" />
                        @endforeach
                    </div>
                </aside>
            @endif
        </div>
    </article>
</x-layouts.public>
