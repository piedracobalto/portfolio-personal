{{-- Desarrollo: layout de terminal — ventana, prompts y salida de consola --}}
<section id="sobre-mi" aria-labelledby="section-headline" class="border-b border-white/10">
    <div class="mx-auto max-w-[1120px] px-6 py-12 md:px-8 md:py-16">
        <div class="dev-terminal surface-tinted overflow-hidden border border-white/10">
            <x-terminal-bar path="~/desarrollo/sobre-mi.md" />

            <div class="grid gap-10 p-6 md:grid-cols-12 md:gap-8 md:p-10">
                <div class="md:col-span-5">
                    <x-kicker class="text-(--accent-text)">{{ $section->label() }}</x-kicker>
                    <h1 id="section-headline" class="mt-5 font-serif text-4xl leading-[1.06] tracking-[-0.04em] text-paper sm:text-5xl">
                        {{ $profile?->headline ?? $section->label() }}
                    </h1>

                    @if ($profile?->summary)
                        <p class="mt-5 text-base leading-relaxed text-paper/65 md:text-[1.02rem]">{{ $profile->summary }}</p>
                    @endif

                    <div class="dev-live mt-7" aria-hidden="true">
                        <div class="flex items-center gap-2 font-mono text-[0.72rem] tracking-[0.04em] text-paper/55">
                            <span class="text-(--accent-text)">$</span>
                            <span>stack --activo</span>
                            <span class="dev-live__cursor text-(--accent-text)">_</span>
                        </div>
                        <div class="dev-live__bars mt-3">
                            @for ($i = 0; $i < 26; $i++)
                                <span style="--i: {{ $i }}; --h: {{ 32 + (($i * 29 + 13) % 68) }}%"></span>
                            @endfor
                        </div>
                    </div>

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
                        <x-kicker class="text-paper/40">Sobre mí</x-kicker>
                        <span class="h-px flex-1 bg-white/10" aria-hidden="true"></span>
                    </div>

                    <div class="profile-blocks mt-5 border-t border-white/15">
                        @forelse ($profile?->blocks ?? [] as $block)
                            <x-profile-block :block="$block" />
                        @empty
                            <p class="py-6 text-paper/60">Perfil en preparación.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
