@props(['section', 'profile' => null])

<section id="sobre-mi" aria-labelledby="section-headline" class="surface-tinted border-b border-white/10">
    <div class="mx-auto max-w-[1120px] px-6 pb-16 pt-14 md:px-8 md:pb-20 md:pt-20">
        <div class="grid gap-10 md:grid-cols-12 md:gap-8">
            <div class="md:col-span-5">
                <x-kicker class="text-(--accent-text)">{{ $section->label() }}</x-kicker>
                <h1 id="section-headline" class="mt-5 font-serif text-4xl leading-[1.04] tracking-[-0.02em] text-paper sm:text-5xl">
                    {{ $profile?->headline ?? $section->label() }}
                </h1>

                @if ($profile?->summary)
                    <p class="mt-5 text-lg leading-relaxed text-paper/70">{{ $profile->summary }}</p>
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

            <div class="md:col-span-7 md:pl-4">
                <x-kicker class="text-paper/45">Sobre mí</x-kicker>

                <div class="mt-5 border-t border-white/15">
                    @forelse ($profile?->blocks ?? [] as $block)
                        <x-profile-block :block="$block" />
                    @empty
                        <p class="py-6 text-paper/60">Perfil en preparación.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>
