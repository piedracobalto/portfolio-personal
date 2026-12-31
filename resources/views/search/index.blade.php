@php
    $posts = $results['posts'];
    $projects = $results['projects'];
    $writings = $results['writings'];
    $total = $posts->count() + $projects->count() + $writings->count();

    $subsectionUrl = function (string $source, string $kind) use ($section): string {
        $match = collect($section->subsections())->search(
            fn (array $sub, string $slug): bool => ($sub['source'] ?? 'projects') === $source
                && in_array($kind, $sub['kinds'] ?? [], true)
        );

        return $match !== false
            ? localized_route('sections.subsection', [$section->slug(), $match])
            : localized_route('sections.show', $section->slug());
    };
@endphp

<x-layouts.public
    :title="__('site.search.title').' — '.$section->label()"
    :section="$section"
    :settings="$settings"
>
    <section class="border-b border-white/10">
        <div class="mx-auto max-w-[1120px] px-6 py-12 md:px-8 md:py-16">
            <x-kicker class="text-(--accent-text)">{{ $section->label() }}</x-kicker>
            <h1 class="mt-3 font-serif text-4xl tracking-[-0.02em] text-paper md:text-5xl">{{ __('site.search.title') }}</h1>

            <form method="GET" action="{{ localized_route('search', $section->slug()) }}" class="mt-6 flex max-w-xl flex-wrap items-center gap-3" role="search">
                <input type="search" name="q" value="{{ $search }}" maxlength="100" placeholder="{{ __('site.search.placeholder') }}" aria-label="{{ __('site.search.label') }}" class="min-w-0 flex-1 rounded border border-white/15 bg-black/20 px-3 py-2.5 text-sm text-paper outline-none placeholder:text-paper/35 focus:border-(--accent-text)">
                <button type="submit" class="border border-(--accent-text) bg-(--accent-text) px-5 py-2.5 font-mono text-[0.7rem] uppercase tracking-[0.14em] text-ink transition-colors hover:bg-transparent hover:text-(--accent-text)">
                    {{ __('site.search.submit') }}
                </button>
            </form>

            @if ($search === '')
                <p class="mt-6 text-paper/60">{{ __('site.search.empty') }}</p>
            @else
                <p class="mt-6 font-mono text-[0.7rem] uppercase tracking-[0.14em] text-paper/50">
                    {{ $total === 1 ? __('site.search.results_one', ['term' => $search]) : __('site.search.results_other', ['count' => $total, 'term' => $search]) }}
                </p>
            @endif
        </div>
    </section>

    @if ($search !== '')
        <section class="mx-auto max-w-[1120px] px-6 py-12 md:px-8 md:py-16">
            @if ($total === 0)
                <p class="text-paper/60">{{ __('site.search.no_results') }}</p>
            @else
                <div class="space-y-12">
                    @if ($posts->isNotEmpty())
                        <div>
                            <h2 class="font-mono text-[0.7rem] uppercase tracking-[0.18em] text-(--accent-text)">Blog</h2>
                            <div class="mt-3 border-t border-white/10">
                                @foreach ($posts as $post)
                                    <article class="border-b border-white/10 py-5">
                                        <p class="font-mono text-[0.65rem] uppercase tracking-[0.14em] text-paper/45">
                                            {{ $section->topicLabel($post->topic) }}
                                            @if ($post->subcategory) · {{ $post->subcategory->name }} @endif
                                        </p>
                                        <h3 class="mt-1 font-serif text-2xl text-paper">
                                            <a href="{{ localized_route('blog.show', [$section->slug(), $post->slug]) }}" class="transition-colors hover:text-(--accent-text)">{{ $post->title }}</a>
                                        </h3>
                                        <p class="mt-2 max-w-3xl text-sm leading-relaxed text-paper/65">{{ $post->summary }}</p>
                                    </article>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if ($projects->isNotEmpty())
                        <div>
                            <h2 class="font-mono text-[0.7rem] uppercase tracking-[0.18em] text-(--accent-text)">Obras</h2>
                            <div class="mt-3 border-t border-white/10">
                                @foreach ($projects as $project)
                                    <article class="border-b border-white/10 py-5">
                                        <p class="font-mono text-[0.65rem] uppercase tracking-[0.14em] text-paper/45">
                                            {{ $section->kindLabel($project->kind) }}
                                            @if ($project->subcategory) · {{ $project->subcategory->name }} @endif
                                        </p>
                                        <h3 class="mt-1 font-serif text-2xl text-paper">
                                            <a href="{{ $subsectionUrl('projects', $project->kind) }}" class="transition-colors hover:text-(--accent-text)">{{ $project->title }}</a>
                                        </h3>
                                        <p class="mt-2 max-w-3xl text-sm leading-relaxed text-paper/65">{{ $project->summary }}</p>
                                    </article>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if ($section->allowsWritings() && $writings->isNotEmpty())
                        <div>
                            <h2 class="font-mono text-[0.7rem] uppercase tracking-[0.18em] text-(--accent-text)">Publicaciones</h2>
                            <div class="mt-3 border-t border-white/10">
                                @foreach ($writings as $writing)
                                    <article class="border-b border-white/10 py-5">
                                        <p class="font-mono text-[0.65rem] uppercase tracking-[0.14em] text-paper/45">
                                            {{ $section->kindLabel($writing->kind) }}
                                            @if ($writing->subcategory) · {{ $writing->subcategory->name }} @endif
                                        </p>
                                        <h3 class="mt-1 font-serif text-2xl text-paper">
                                            <a href="{{ $subsectionUrl('writings', $writing->kind) }}" class="transition-colors hover:text-(--accent-text)">{{ $writing->title }}</a>
                                        </h3>
                                        <p class="mt-2 max-w-3xl text-sm leading-relaxed text-paper/65">{{ $writing->summary }}</p>
                                    </article>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            @endif
        </section>
    @endif
</x-layouts.public>
