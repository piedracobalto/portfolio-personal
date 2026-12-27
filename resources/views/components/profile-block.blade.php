@props(['block'])

<div class="border-b border-line py-6 first:pt-0 last:border-b-0 last:pb-0">
    @if ($block->kicker)
        <p class="font-mono text-[0.68rem] uppercase tracking-[0.2em] text-(--accent)">{{ $block->kicker }}</p>
    @endif

    @if ($block->title)
        <h3 class="profile-block-title mt-2 font-serif text-xl leading-snug tracking-[-0.01em] text-ink">{{ $block->title }}</h3>
    @endif

    <div class="prose-editorial mt-3">
        {!! $block->renderedBody() !!}
    </div>
</div>
