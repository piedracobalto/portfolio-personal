@props(['section' => null, 'subsection' => null])

<header class="site-header sticky top-0 z-30 border-b border-white/10 bg-ink">
    <div class="h-[2px] w-full bg-(--accent)" aria-hidden="true"></div>

    <div class="mx-auto flex max-w-[1120px] flex-wrap items-center justify-between gap-x-8 gap-y-3 px-6 py-4 md:px-8">
        <span class="flex items-center gap-2.5 font-serif text-lg font-medium tracking-[-0.01em] text-paper">
            <span class="inline-block h-1.5 w-1.5 bg-(--accent-text)" aria-hidden="true"></span>
            Pedro Cuomo Ghio
        </span>

        <div class="flex flex-wrap items-center gap-x-6 gap-y-2">
            @if ($section)
                <nav aria-label="{{ __('site.nav.section_aria', ['section' => $section->label()]) }}" class="flex flex-wrap items-center gap-x-5 gap-y-2">
                    <a href="{{ localized_route('sections.show', $section->slug()) }}"
                       @class([
                           'font-mono text-[0.72rem] uppercase tracking-[0.16em] transition-colors',
                           'text-(--accent-text) underline decoration-2 underline-offset-[6px]' => $subsection === null,
                           'text-paper/55 hover:text-paper' => $subsection !== null,
                       ])
                       @if ($subsection === null) aria-current="page" @endif
                    >{{ __('site.nav.home') }}</a>

                    @foreach ($section->subsections() as $slug => $item)
                        @php $active = $subsection === $slug; @endphp

                        <a href="{{ localized_route('sections.subsection', [$section->slug(), $slug]) }}"
                           @class([
                               'font-mono text-[0.72rem] uppercase tracking-[0.16em] transition-colors',
                               'text-(--accent-text) underline decoration-2 underline-offset-[6px]' => $active,
                               'text-paper/55 hover:text-paper' => ! $active,
                           ])
                           @if ($active) aria-current="page" @endif
                        >{{ $item['label'] }}</a>
                    @endforeach
                </nav>
            @endif

            @if ($section)
                <form method="GET" action="{{ localized_route('search', $section->slug()) }}" class="flex items-center gap-2" role="search">
                    <input type="search" name="q" value="{{ request()->routeIs('search') ? request('q') : '' }}" maxlength="100" placeholder="{{ __('site.search.placeholder') }}" aria-label="{{ __('site.search.label') }}" class="w-32 border border-white/15 bg-black/20 px-2.5 py-1.5 font-mono text-[0.68rem] text-paper outline-none placeholder:text-paper/35 focus:border-(--accent-text) sm:w-40">
                    <button type="submit" class="font-mono text-[0.68rem] uppercase tracking-[0.14em] text-paper/55 transition-colors hover:text-paper">{{ __('site.search.submit') }}</button>
                </form>
            @endif

            <x-locale-switch />
        </div>
    </div>
</header>
