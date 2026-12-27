{{-- Música: estudio creativo — terracota cálida, vinilo girando, waveforms vivas y notas de estudio --}}
@php
    $blocks = $profile?->blocks ?? collect();
    $panelBlocks = $blocks->take(3);
    $extraBlocks = $blocks->slice(3)->values();
@endphp
<section id="sobre-mi" aria-labelledby="section-headline" class="music-hero relative overflow-hidden surface-tinted border-b border-white/10">
    <div class="music-hero__halo" aria-hidden="true"></div>
    <div class="music-hero__halo music-hero__halo--small" aria-hidden="true"></div>

    <div class="music-hero__vinyl-wrap absolute -right-24 top-1/2 hidden h-[34rem] w-[34rem] -translate-y-1/2 lg:block" aria-hidden="true">
        <svg class="music-hero__vinyl h-full w-full text-[#ffb26b] opacity-30"
             viewBox="0 0 400 400" fill="none" stroke="currentColor">
            <circle cx="200" cy="200" r="190" stroke-width="1.5" />
            <circle cx="200" cy="200" r="164" stroke-width="1" />
            <circle cx="200" cy="200" r="138" stroke-width="1" />
            <circle cx="200" cy="200" r="112" stroke-width="1" />
            <circle cx="200" cy="200" r="86" stroke-width="1" />
            <circle cx="200" cy="200" r="44" stroke-width="2" />
            <circle cx="200" cy="200" r="9" fill="currentColor" stroke="none" />
            <path d="M64 118a164 164 0 0 1 92-82" stroke-width="4" stroke-linecap="round" />
            <path d="M328 292a164 164 0 0 1-68 62" stroke-width="3" stroke-linecap="round" opacity="0.7" />
        </svg>
    </div>

    <div class="relative z-10 mx-auto max-w-[1120px] px-6 pb-16 pt-14 md:px-8 md:pb-20 md:pt-20">
        <div class="grid gap-12 md:grid-cols-12 md:gap-8">
            <div class="md:col-span-7">
                <x-kicker class="text-[#ffb26b]">{{ $section->label() }}</x-kicker>

                <h1 id="section-headline" class="mt-5 max-w-2xl font-serif text-5xl leading-[0.98] tracking-[-0.015em] text-[#fff1e6] sm:text-6xl lg:text-[4.25rem]">
                    {{ $profile?->headline ?? $section->label() }}
                </h1>

                @if ($profile?->summary)
                    <p class="mt-6 max-w-xl text-lg leading-relaxed text-[#fff1e6]/80">{{ $profile->summary }}</p>
                @endif

                <x-waveform :seed="$profile?->headline ?? $section->label()" :bars="34" class="music-wave-live mt-7 h-10 w-full max-w-sm text-[#ffb26b]" />

                <div class="music-chain mt-8 max-w-xl">
                    <p class="font-mono text-[0.62rem] uppercase tracking-[0.2em] text-[#ffb26b]">Cadena de producción</p>
                    <ol class="mt-4 grid gap-x-6 gap-y-5 sm:grid-cols-2">
                        @foreach ([
                            ['Grabación', 'Captura de la señal y de la interpretación.'],
                            ['Edición', 'Montaje y elección de las tomas que suman.'],
                            ['Mezcla', 'Balance y espacio para cada elemento.'],
                            ['Masterización', 'Nivel y traducción final de la obra.'],
                        ] as $step)
                            <li class="border-t border-[#fff1e6]/20 pt-3">
                                <span class="font-serif text-2xl italic leading-none text-[#ffb26b]" aria-hidden="true">0{{ $loop->iteration }}</span>
                                <p class="mt-2 font-serif text-xl leading-none text-[#fff1e6]">{{ $step[0] }}</p>
                                <p class="mt-1.5 text-sm leading-relaxed text-[#fff1e6]/65">{{ $step[1] }}</p>
                            </li>
                        @endforeach
                    </ol>
                </div>

                @if ($extraBlocks->isNotEmpty())
                    <div class="music-hero__panel mt-9 p-6 md:p-7">
                        <div class="flex items-center gap-3">
                            <x-kicker class="text-[#ffb26b]">Formación y docencia</x-kicker>
                            <span class="h-px flex-1 bg-[#fff1e6]/15" aria-hidden="true"></span>
                        </div>

                        <div class="profile-blocks profile-blocks--plain mt-5 grid gap-x-8 gap-y-6 border-t border-[#fff1e6]/15 pt-5 sm:grid-cols-2 [&_.profile-block]:border-b-0 [&_.profile-block]:py-0">
                            @foreach ($extraBlocks as $block)
                                <x-profile-block :block="$block" />
                            @endforeach
                        </div>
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

            <div class="md:col-span-5">
                <div class="music-hero__panel p-6 md:p-7">
                    <div class="flex items-center gap-3">
                        <x-kicker class="text-[#ffb26b]">Sobre mí</x-kicker>
                        <span class="h-px flex-1 bg-[#fff1e6]/15" aria-hidden="true"></span>
                    </div>

                    <div class="profile-blocks mt-5 border-t border-[#fff1e6]/15">
                        @forelse ($panelBlocks as $block)
                            <x-profile-block :block="$block" />
                        @empty
                            <p class="py-6 text-[#fff1e6]/60">Perfil en preparación.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
