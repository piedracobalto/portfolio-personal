@props(['section', 'post'])

@php
    $dateFormat = app()->getLocale() === 'en' ? 'F j, Y' : 'j \\d\\e F \\d\\e Y';
    $date = $post->published_at?->copy()->locale(app()->getLocale())->translatedFormat($dateFormat) ?? '';
    $href = localized_route('blog.show', [$section->slug(), $post->slug]);
    $topic = $section->topicLabel($post->topic);
@endphp

@if ($section === \App\Enums\Section::Music)
    <a href="{{ $href }}" class="music-row group grid gap-3 border-b border-[#3a1d0f]/15 py-6 transition-colors md:grid-cols-12 md:items-center md:gap-6">
        <div class="font-mono text-[0.7rem] uppercase tracking-[0.16em] text-[#9a3412] md:col-span-3">
            <span class="block">{{ $topic }}</span>
            <span class="mt-1 block text-[#3a1d0f]/70">{{ $date }} · {{ __('site.blog.read_time', ['minutes' => $post->readingMinutes()]) }}</span>
        </div>
        <div class="md:col-span-7">
            <h3 class="font-serif text-2xl italic leading-snug tracking-[-0.01em] text-[#2b140a] md:text-[1.7rem]">{{ $post->title }}</h3>
            <p class="mt-2 max-w-2xl text-[0.95rem] leading-relaxed text-[#3a1d0f]/75">{{ $post->summary }}</p>
        </div>
        <div class="font-mono text-[0.7rem] uppercase tracking-[0.14em] text-[#3a1d0f]/70 transition-colors group-hover:text-[#c2410c] md:col-span-2 md:text-right">
            {{ __('site.blog.more') }} <span aria-hidden="true">→</span>
        </div>
    </a>
@elseif ($section === \App\Enums\Section::Dev)
    <a href="{{ $href }}" class="group grid gap-2 border-b border-white/10 py-6 transition-colors hover:bg-(--accent)/[0.08] md:grid-cols-12 md:gap-6">
        <div class="font-mono text-[0.7rem] uppercase tracking-[0.12em] md:col-span-2">
            <p class="text-(--accent-text)">[{{ $post->topic }}]</p>
            <p class="mt-1 text-paper/45">{{ $date }}</p>
            <p class="mt-1 text-paper/40">{{ __('site.blog.read_time', ['minutes' => $post->readingMinutes()]) }}</p>
        </div>
        <div class="md:col-span-8">
            <h3 class="font-serif text-2xl leading-snug tracking-[-0.02em] text-paper">
                <span class="mr-2 text-(--accent-text)" aria-hidden="true">→</span>{{ $post->title }}
            </h3>
            <p class="mt-2 max-w-2xl text-[0.95rem] leading-relaxed text-paper/65">{{ $post->summary }}</p>
        </div>
        <div class="font-mono text-[0.7rem] uppercase tracking-[0.14em] text-(--accent-text) md:col-span-2 md:text-right">
            {{ $topic }} <span aria-hidden="true">→</span>
        </div>
    </a>
@else
    <a href="{{ $href }}" class="group grid gap-2 border-b border-white/10 py-6 transition-colors hover:bg-white/[0.025] md:grid-cols-12 md:gap-6">
        <div class="font-mono text-[0.66rem] uppercase tracking-[0.16em] md:col-span-2">
            <p class="font-bold text-(--accent-text)">{{ $topic }}</p>
            <p class="mt-1 text-paper/45">{{ $date }}</p>
            <p class="mt-1 text-paper/40">{{ __('site.blog.read_time', ['minutes' => $post->readingMinutes()]) }}</p>
        </div>
        <div class="md:col-span-8">
            <h3 class="font-serif text-2xl font-bold leading-snug tracking-[-0.01em] text-paper">{{ $post->title }}</h3>
            <p class="mt-2 max-w-2xl text-[0.95rem] leading-relaxed text-paper/65">{{ $post->summary }}</p>
        </div>
        <div class="font-mono text-[0.68rem] uppercase tracking-[0.14em] text-(--accent-text) md:col-span-2 md:text-right">
            {{ __('site.blog.more') }} <span aria-hidden="true">→</span>
        </div>
    </a>
@endif
