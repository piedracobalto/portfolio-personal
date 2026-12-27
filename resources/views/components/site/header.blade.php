@props(['section' => null])

<header class="sticky top-0 z-30 border-b border-line bg-paper">
    <div class="mx-auto flex max-w-[1120px] flex-wrap items-center justify-between gap-x-8 gap-y-3 px-6 py-4 md:px-8">
        <a href="{{ route('home') }}" class="font-serif text-lg font-medium tracking-[-0.01em] text-ink">
            Pedro Cuomo Ghio
        </a>

        <nav aria-label="Navegación principal" class="flex flex-wrap items-center gap-x-6 gap-y-2">
            @foreach (\App\Enums\Section::cases() as $item)
                @php $active = $section !== null && $section === $item; @endphp

                <a href="{{ route('sections.show', $item->slug()) }}"
                   style="--item-accent: {{ $item->accentVar() }}"
                   @class([
                       'font-mono text-[0.72rem] uppercase tracking-[0.16em] transition-colors',
                       'text-(--item-accent) underline decoration-2 underline-offset-[6px]' => $active,
                       'text-ink-soft hover:text-(--item-accent)' => ! $active,
                   ])
                   @if ($active) aria-current="page" @endif
                >{{ $item->shortLabel() }}</a>
            @endforeach

            @if (Route::has('contact'))
                <a href="{{ route('contact') }}" class="font-mono text-[0.72rem] uppercase tracking-[0.16em] text-ink-soft transition-colors hover:text-ink">
                    Contacto
                </a>
            @endif
        </nav>
    </div>
</header>
