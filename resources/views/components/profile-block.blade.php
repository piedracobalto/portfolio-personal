@props(['block'])

<div class="profile-block border-b border-white/10 py-6 first:pt-0 last:border-b-0 last:pb-0">
    @if ($block->kicker)
        <p class="font-mono text-[0.68rem] uppercase tracking-[0.2em] text-(--accent-text)">{{ $block->kicker }}</p>
    @endif

    @if ($block->title)
        <h3 class="profile-block-title mt-2 font-serif text-xl leading-snug tracking-[-0.01em] text-paper">{{ $block->title }}</h3>
    @endif

    <div class="prose-editorial mt-3">
        {!! $block->renderedBody() !!}
    </div>
</div>
