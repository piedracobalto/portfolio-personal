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

            <x-locale-switch />
        </div>
    </div>
</header>
