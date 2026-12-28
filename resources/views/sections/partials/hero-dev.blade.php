{{-- Desarrollo: layout de terminal — ventana, prompts y salida de consola --}}
@php
    $blocks = $profile?->blocks ?? collect();
    $leftKickers = ['EXPERIENCIA', 'STACK'];
    // Se compara el kicker base (español) para que la posición no cambie con el idioma.
    $rawKicker = fn ($block): string => mb_strtoupper((string) ($block->getAttributes()['kicker'] ?? ''));
    $isLeftBlock = fn ($block): bool => in_array($rawKicker($block), $leftKickers, true);
    $leftBlocks = $blocks->filter($isLeftBlock)->values();
    $panelBlocks = $blocks->reject($isLeftBlock)->values();
@endphp
<section id="sobre-mi" aria-labelledby="section-headline" class="border-b border-white/10">
    <div class="mx-auto max-w-[1120px] px-6 py-12 md:px-8 md:py-16">
        <div class="dev-terminal surface-tinted overflow-hidden border border-white/10">
            <x-terminal-bar :path="__('site.dev.terminal_path')" />

            <div class="grid gap-10 p-6 md:grid-cols-12 md:gap-8 md:p-10">
                <div class="md:col-span-5">
                    <x-kicker class="text-(--accent-text)">{{ $section->label() }}</x-kicker>
                    <h1 id="section-headline" class="mt-5 font-serif text-4xl leading-[1.06] tracking-[-0.04em] text-paper sm:text-5xl">
                        {{ $profile?->headline ?? $section->label() }}
                    </h1>

                    @if ($profile?->summary)
                        <p class="mt-5 text-base leading-relaxed text-paper/65 md:text-[1.02rem]">{{ $profile->summary }}</p>
                    @endif

                    <div class="dev-net mt-7" aria-hidden="true">
                        <div class="flex items-center justify-between gap-4 font-mono text-[0.68rem] text-paper/55">
                            <span>
                                <span class="text-(--accent-text)">$</span> ping portfolio.dev<span class="dev-cursor text-(--accent-text)">_</span>
                            </span>
                            <span class="text-(--accent-text)">{{ __('site.dev.connected') }}</span>
                        </div>
                        <div class="dev-net__track mt-3">
                            <span class="dev-net__node dev-net__node--origin"></span>
                            <span class="dev-net__line"></span>
                            <span class="dev-net__packet" style="--i: 0"></span>
                            <span class="dev-net__packet" style="--i: 1"></span>
                            <span class="dev-net__packet" style="--i: 2"></span>
                            <span class="dev-net__packet" style="--i: 3"></span>
                            <span class="dev-net__node dev-net__node--target"></span>
                        </div>
                        <div class="mt-2 flex max-w-[22rem] items-center justify-between font-mono text-[0.58rem] uppercase tracking-[0.16em] text-paper/40">
                            <span>{{ __('site.dev.client') }}</span>
                            <span>{{ __('site.dev.network') }}</span>
                            <span>{{ __('site.dev.server') }}</span>
                        </div>
                    </div>

                    @if ($leftBlocks->isNotEmpty())
                        <div class="profile-blocks profile-blocks--plain mt-8 border-t border-white/10 pt-6">
                            @foreach ($leftBlocks as $block)
                                <x-profile-block :block="$block" />
                            @endforeach
                        </div>
                    @endif

                    @if ($profile?->photo)
                        <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($profile->photo->path) }}"
                             alt="{{ $profile->photo->alt_text }}"
                             @if ($profile->photo->width) width="{{ $profile->photo->width }}" @endif
                             @if ($profile->photo->height) height="{{ $profile->photo->height }}" @endif
                             loading="lazy"
                             class="mt-8 aspect-[4/5] w-full max-w-sm object-cover">
                    @endif
                </div>

                <div class="md:col-span-7 md:border-l md:border-white/10 md:pl-8">
                    <div class="flex items-center gap-3">
                        <x-kicker class="text-paper/40">{{ __('site.about.title') }}</x-kicker>
                        <span class="h-px flex-1 bg-white/10" aria-hidden="true"></span>
                    </div>

                    <div class="profile-blocks mt-5 border-t border-white/15">
                        @forelse ($panelBlocks as $block)
                            <x-profile-block :block="$block" />
                        @empty
                            <p class="py-6 text-paper/60">{{ __('site.about.loading') }}</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
