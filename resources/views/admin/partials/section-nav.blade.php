@php
    $activeSubsection = (string) request()->query('subsection', '');
    $links = [];

    foreach ($section->subsections() as $slug => $sub) {
        $source = $sub['source'] ?? 'projects';

        if ($source === 'posts') {
            $links[] = [
                'url' => route('admin.posts.index', $section->value),
                'label' => $sub['label'],
                'active' => request()->routeIs('admin.posts.*'),
            ];
        } elseif ($source === 'writings') {
            $links[] = [
                'url' => route('admin.writings.index', ['subsection' => $slug]),
                'label' => $sub['label'],
                'active' => request()->routeIs('admin.writings.*') && $activeSubsection === $slug,
            ];
        } else {
            $links[] = [
                'url' => route('admin.projects.index', ['section' => $section->value, 'subsection' => $slug]),
                'label' => $sub['label'],
                'active' => request()->routeIs('admin.projects.*') && $activeSubsection === $slug,
            ];
        }
    }

    $links[] = [
        'url' => route('admin.categories.index', $section->value),
        'label' => 'Categorías',
        'active' => request()->routeIs('admin.categories.*'),
    ];

    $links[] = [
        'url' => route('admin.profile.edit', $section->value),
        'label' => 'Sobre mí',
        'active' => request()->routeIs('admin.profile.*'),
    ];

    $links[] = [
        'url' => route('admin.downloads.index', $section->value),
        'label' => 'Descargables',
        'active' => request()->routeIs('admin.downloads.*'),
    ];

    $links[] = [
        'url' => route('admin.media.index', $section->value),
        'label' => 'Media',
        'active' => request()->routeIs('admin.media.*'),
    ];

    $links[] = [
        'url' => route('admin.footer.edit', $section->value),
        'label' => 'Footer',
        'active' => request()->routeIs('admin.footer.*'),
    ];
@endphp

<nav class="mb-8 flex flex-wrap gap-x-5 gap-y-2 border-b border-white/10 pb-4" aria-label="Contenido de {{ $section->shortLabel() }}">
    @foreach ($links as $link)
        <a href="{{ $link['url'] }}"
           @class([
               'font-mono text-[0.72rem] uppercase tracking-[0.14em] transition-colors',
               'text-(--accent-text) underline decoration-2 underline-offset-[5px]' => $link['active'],
               'text-paper/55 hover:text-paper' => ! $link['active'],
           ])
           @if ($link['active']) aria-current="page" @endif
        >{{ $link['label'] }}</a>
    @endforeach
</nav>
