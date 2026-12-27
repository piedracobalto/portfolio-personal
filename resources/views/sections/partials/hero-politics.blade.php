{{-- Ciencia Política: layout académico — resumen con capitular, reglas dobles y numerales romanos --}}
@php
    $blocks = $profile?->blocks ?? collect();
    $panelBlocks = $blocks->take(2);
    $extraBlocks = $blocks->slice(2)->values();
@endphp
<section id="sobre-mi" aria-labelledby="section-headline" class="surface-tinted border-b border-white/10">
    <div class="mx-auto max-w-[1120px] px-6 pb-16 pt-14 md:px-8 md:pb-20 md:pt-20">
        <div class="grid gap-10 md:grid-cols-12 md:gap-8">
            <div class="md:col-span-7">
                <div class="flex items-center gap-2.5 text-(--accent-text)">
                    <x-section-icon :section="$section" class="h-5 w-5" />
                    <x-kicker class="text-(--accent-text)">{{ $section->label() }}</x-kicker>
                </div>

                <h1 id="section-headline" class="mt-5 max-w-2xl font-serif text-4xl leading-[1.04] tracking-[-0.02em] text-paper sm:text-5xl lg:text-[3.35rem]">
                    {{ $profile?->headline ?? $section->label() }}
                </h1>

                @if ($profile?->summary)
                    <div class="mt-7 border-t-[3px] border-double border-white/25 pt-4">
                        <p class="font-mono text-[0.65rem] font-bold uppercase tracking-[0.18em] text-(--accent-text)">Resumen</p>
                        <p class="politics-abstract mt-2 text-[1.08rem] leading-[1.65] text-paper/80">{{ $profile->summary }}</p>
                    </div>
                @endif

                @php
                    $hemicycleRows = [
                        ['r' => 30, 'n' => 7],
                        ['r' => 50, 'n' => 11],
                        ['r' => 70, 'n' => 15],
                        ['r' => 90, 'n' => 19],
                    ];
                    $seat = 0;
                @endphp
                <svg class="politics-hemicycle mt-7 h-28 w-full max-w-md text-(--accent-text)" viewBox="0 0 320 130" fill="none" aria-hidden="true">
                    @foreach ($hemicycleRows as $row)
                        @for ($k = 0; $k < $row['n']; $k++)
                            @php
                                $angle = M_PI - (M_PI * ($k + 0.5) / $row['n']);
                                $x = 160 + $row['r'] * cos($angle);
                                $y = 118 - $row['r'] * sin($angle);
                            @endphp
                            <circle cx="{{ number_format($x, 1, '.', '') }}" cy="{{ number_format($y, 1, '.', '') }}" r="3.1" style="--i: {{ $seat }}" />
                            @php $seat++; @endphp
                        @endfor
                    @endforeach
                </svg>

                <dl class="politics-dossier mt-7 grid gap-x-6 gap-y-4 border-t-[3px] border-double border-white/25 pt-4 sm:grid-cols-2">
                    <div>
                        <dt class="font-mono text-[0.62rem] font-bold uppercase tracking-[0.18em] text-(--accent-text)">Objeto</dt>
                        <dd class="mt-1 text-[0.95rem] leading-relaxed text-paper/75">Tecnología, Estado y políticas públicas.</dd>
                    </div>
                    <div>
                        <dt class="font-mono text-[0.62rem] font-bold uppercase tracking-[0.18em] text-(--accent-text)">Líneas</dt>
                        <dd class="mt-1 text-[0.95rem] leading-relaxed text-paper/75">Gobierno digital · compras públicas · IA.</dd>
                    </div>
                    <div>
                        <dt class="font-mono text-[0.62rem] font-bold uppercase tracking-[0.18em] text-(--accent-text)">Método</dt>
                        <dd class="mt-1 text-[0.95rem] leading-relaxed text-paper/75">Evidencia, verificación humana y agentes de IA.</dd>
                    </div>
                    <div>
                        <dt class="font-mono text-[0.62rem] font-bold uppercase tracking-[0.18em] text-(--accent-text)">Enfoque</dt>
                        <dd class="mt-1 text-[0.95rem] leading-relaxed text-paper/75">Investigación aplicada a la gestión estatal.</dd>
                    </div>
                </dl>

                @if ($extraBlocks->isNotEmpty())
                    <div class="profile-blocks profile-blocks--plain mt-8 grid gap-x-8 gap-y-6 border-t-[3px] border-double border-white/25 pt-5 sm:grid-cols-2 [&_.profile-block]:border-b-0 [&_.profile-block]:py-0">
                        @foreach ($extraBlocks as $block)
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

            <div class="md:col-span-5">
                <div class="flex items-center gap-3">
                    <x-kicker class="text-paper/45">Sobre mí</x-kicker>
                    <span class="h-px flex-1 bg-white/10" aria-hidden="true"></span>
                </div>

                <div class="profile-blocks mt-5 border-t border-white/15">
                    @forelse ($panelBlocks as $block)
                        <x-profile-block :block="$block" />
                    @empty
                        <p class="py-6 text-paper/60">Perfil en preparación.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>
