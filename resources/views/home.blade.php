<x-layouts.gate>
    {{-- Intro de carga (solo CSS; se oculta con prefers-reduced-motion) --}}
    <div class="gate-preloader" aria-hidden="true">
        <div class="gate-preloader__brand">
            <span class="font-serif text-2xl tracking-[-0.01em] text-paper sm:text-3xl">Pedro Cuomo Ghio</span>
            <span class="gate-preloader__bars"><i></i><i></i><i></i></span>
        </div>
        <div class="gate-preloader__slabs">
            <span></span><span></span><span></span>
        </div>
    </div>

    <main class="gate flex min-h-svh flex-col">
        <header class="gate-reveal relative flex items-center justify-center px-5 py-5 text-center md:px-8 md:py-6" style="--reveal-delay: 1250ms">
            <h1 class="font-serif text-2xl leading-none tracking-[-0.015em] text-paper sm:text-3xl">
                Pedro Cuomo Ghio
            </h1>
            <x-locale-switch class="absolute right-5 top-1/2 -translate-y-1/2 md:right-8" />
        </header>

        <nav aria-label="{{ __('site.nav.sections_aria') }}" class="gate-paths px-4 pb-4 md:px-6 md:pb-6">
            @foreach (\App\Enums\Section::cases() as $section)
                <a href="{{ localized_route('sections.show', $section->slug()) }}"
                   data-section="{{ $section->value }}"
                   style="--accent: {{ $section->accentVar() }}; --reveal-delay: {{ 1330 + $loop->index * 110 }}ms"
                   class="path-panel gate-reveal group relative flex min-h-[15rem] flex-col justify-between overflow-hidden p-6 text-paper focus-visible:outline-paper md:min-h-0 md:p-8">
                    <span class="path-panel__sweep" aria-hidden="true"></span>

                    @if ($section === \App\Enums\Section::Music)
                        <svg class="path-panel__motif path-panel__motif--waves pointer-events-none absolute -bottom-2 -left-[6%] h-44 w-[112%] text-(--accent-text)"
                             viewBox="0 0 400 160" preserveAspectRatio="none" fill="none" stroke="currentColor" aria-hidden="true">
                            <path d="M-10 92 C 45 28, 95 142, 155 80 S 265 18, 325 96 S 395 132, 430 60" stroke-width="1.6" />
                            <path d="M-10 112 C 50 58, 100 160, 165 100 S 275 44, 335 116 S 400 146, 440 86" stroke-width="1" opacity="0.55" />
                            <path d="M-10 70 C 35 8, 88 122, 142 60 S 252 -2, 312 76 S 382 112, 422 42" stroke-width="1" opacity="0.35" />
                        </svg>
                    @elseif ($section === \App\Enums\Section::Dev)
                        <span class="path-panel__motif path-panel__motif--glyph pointer-events-none absolute -bottom-5 right-3 select-none font-mono text-[7.5rem] font-medium leading-none tracking-[-0.08em] text-(--accent-text) md:text-[8.5rem]" aria-hidden="true">&gt;_</span>
                    @else
                        <span class="path-panel__motif path-panel__motif--glyph pointer-events-none absolute -bottom-10 right-2 select-none font-serif text-[11rem] font-bold leading-none text-(--accent-text) md:text-[12.5rem]" aria-hidden="true">§</span>
                    @endif

                    <span class="relative z-10 flex items-start justify-between gap-4">
                        <span class="option-tile__icon">
                            <x-section-icon :section="$section" />
                        </span>
                        <span class="path-panel__arrow inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-white/20 font-mono text-base leading-none" aria-hidden="true">→</span>
                    </span>

                    @if ($section === \App\Enums\Section::Music)
                        <span class="path-panel__reveal">
                            <span class="path-panel__reveal-kicker font-mono text-[0.62rem] uppercase tracking-[0.2em] text-paper/65">{{ __('site.home.explore') }}</span>
                            <x-waveform :seed="$section->shortLabel()" :bars="36" class="path-panel__wave h-10 w-full max-w-xs text-paper/85" />
                            <span class="flex flex-wrap gap-x-4 gap-y-1.5">
                                @foreach ($section->subsections() as $slug => $sub)
                                    <span class="path-panel__reveal-item font-serif text-xl italic leading-none text-paper" style="--n: {{ $loop->index }}">{{ $sub['label'] }}</span>
                                @endforeach
                            </span>
                        </span>
                    @elseif ($section === \App\Enums\Section::Dev)
                        <span class="path-panel__reveal">
                            <span class="path-panel__reveal-kicker font-mono text-[0.68rem] normal-case tracking-[0.08em] text-paper/70">{{ __('site.home.dev_ls') }}</span>
                            <span class="flex flex-col gap-1.5 font-mono text-[0.78rem] leading-none text-paper">
                                @foreach ($section->subsections() as $slug => $sub)
                                    <span class="path-panel__reveal-item" style="--n: {{ $loop->index }}"><span class="text-paper/60" aria-hidden="true">&gt;</span> {{ $sub['label'] }}</span>
                                @endforeach
                                <span class="path-panel__reveal-item inline-flex items-center gap-1 text-paper/70" style="--n: {{ count($section->subsections()) }}"><span aria-hidden="true">&gt;</span><span class="path-panel__cursor" aria-hidden="true">_</span></span>
                            </span>
                        </span>
                    @else
                        <span class="path-panel__reveal">
                            <span class="path-panel__reveal-kicker font-mono text-[0.62rem] uppercase tracking-[0.2em] text-paper/65">{{ __('site.home.explore') }}</span>
                            {{-- Mesa redonda en rosca: anillo, seis personas (un color cada una) y acuerdo central --}}
                            <svg class="path-panel__rosette h-56 w-56 self-center text-paper/90" viewBox="0 0 150 150" fill="none" aria-hidden="true">
                                <path class="path-panel__rosette-ring" d="M75 33a42 42 0 1 1 0 84 42 42 0 1 1 0-84Zm0 21a21 21 0 1 0 0 42 21 21 0 1 0 0-42Z" fill="currentColor" fill-opacity="0.14" fill-rule="evenodd" stroke="currentColor" stroke-width="1.5" />
                                <path class="path-panel__rosette-diamond politics-agreement" d="M75 64.5 85.5 75 75 85.5 64.5 75Z" stroke="none" />
                                <circle class="path-panel__rosette-dot politics-party-1" style="--i: 0" cx="75" cy="21" r="7.4" stroke="none" />
                                <circle class="path-panel__rosette-dot politics-party-2" style="--i: 1" cx="121.77" cy="48" r="7.4" stroke="none" />
                                <circle class="path-panel__rosette-dot politics-party-3" style="--i: 2" cx="121.77" cy="102" r="7.4" stroke="none" />
                                <circle class="path-panel__rosette-dot politics-party-4" style="--i: 3" cx="75" cy="129" r="7.4" stroke="none" />
                                <circle class="path-panel__rosette-dot politics-party-5" style="--i: 4" cx="28.23" cy="102" r="7.4" stroke="none" />
                                <circle class="path-panel__rosette-dot politics-party-6" style="--i: 5" cx="28.23" cy="48" r="7.4" stroke="none" />
                            </svg>
                            <span class="flex flex-wrap gap-x-4 gap-y-1 font-mono text-[0.7rem] uppercase tracking-[0.16em] text-paper">
                                @foreach ($section->subsections() as $slug => $sub)
                                    <span class="path-panel__reveal-item" style="--n: {{ $loop->index }}">{{ $sub['label'] }}</span>
                                @endforeach
                            </span>
                        </span>
                    @endif

                    <span class="relative z-10 mt-auto block pt-14">
                        <span class="path-panel__label block font-serif">{{ $section->shortLabel() }}</span>
                        <span class="path-panel__tagline mt-3 block max-w-sm text-[0.95rem] leading-relaxed text-paper/70">
                            {{ $section->tagline() }}
                        </span>
                    </span>
                </a>
            @endforeach
        </nav>
    </main>

    {{-- Transiciones temáticas al entrar a cada camino --}}
    <div id="path-transition" class="path-transition" aria-hidden="true" data-scene="">
        {{-- Música: ondas que se dibujan y nodos que se conectan paso a paso --}}
        <div class="scene scene--music" data-section="music" style="--accent: var(--color-accent-music); --scene-out-delay: 1400ms">
            <svg class="scene-music__svg" viewBox="0 0 1440 900" preserveAspectRatio="xMidYMid slice" fill="none" aria-hidden="true">
                <path class="scene-music__wave scene-music__wave--1" pathLength="1" d="M-80 540 C 220 330, 430 720, 760 520 S 1220 300, 1540 490" />
                <path class="scene-music__wave scene-music__wave--2" pathLength="1" d="M-80 620 C 260 440, 480 790, 820 600 S 1240 410, 1540 580" />
                <path class="scene-music__wave scene-music__wave--3" pathLength="1" d="M-80 440 C 180 250, 460 610, 780 420 S 1180 190, 1540 380" />
                <g class="scene-music__links">
                    <path pathLength="1" style="--j: 0" d="M 240 500 C 330 420, 420 440, 520 545" />
                    <path pathLength="1" style="--j: 1" d="M 520 545 C 640 470, 750 430, 880 500" />
                    <path pathLength="1" style="--j: 2" d="M 880 500 C 1000 390, 1130 390, 1220 455" />
                    <path pathLength="1" style="--j: 3" d="M 520 545 C 600 560, 650 520, 760 470" />
                </g>
                <g class="scene-music__node" style="--i: 0"><circle class="ring" cx="240" cy="500" r="15" /><circle class="core" cx="240" cy="500" r="5" /></g>
                <g class="scene-music__node" style="--i: 1"><circle class="ring" cx="520" cy="545" r="15" /><circle class="core" cx="520" cy="545" r="5" /></g>
                <g class="scene-music__node" style="--i: 2"><circle class="ring" cx="880" cy="500" r="15" /><circle class="core" cx="880" cy="500" r="5" /></g>
                <g class="scene-music__node" style="--i: 3"><circle class="ring" cx="1220" cy="455" r="15" /><circle class="core" cx="1220" cy="455" r="5" /></g>
                <g class="scene-music__node" style="--i: 4"><circle class="ring" cx="760" cy="470" r="15" /><circle class="core" cx="760" cy="470" r="5" /></g>
            </svg>
            <p class="scene__caption scene-music__caption font-serif">{{ __('site.home.scenes.music_caption') }} <span>{{ __('site.home.scenes.music_sub') }}</span></p>
        </div>

        {{-- Desarrollo: arranque de terminal --}}
        <div class="scene scene--dev" data-section="dev" style="--accent: var(--color-accent-dev); --scene-out-delay: 900ms">
            <div class="scene-dev__boot">
                <p class="scene-dev__line" style="--i: 0"><span class="scene-dev__prompt">$</span> {{ __('site.home.scenes.dev_open') }}</p>
                <p class="scene-dev__line" style="--i: 1"><span class="scene-dev__prompt">&gt;</span> {{ __('site.home.scenes.dev_loading') }}</p>
                <p class="scene-dev__line" style="--i: 2"><span class="scene-dev__prompt">&gt;</span> {{ __('site.home.scenes.dev_compiling') }}</p>
                <p class="scene-dev__line" style="--i: 3"><span class="scene-dev__prompt">&gt;</span> {{ __('site.home.scenes.dev_ready') }}<span class="scene-dev__cursor">_</span></p>
                <div class="scene-dev__progress"><span></span></div>
            </div>
        </div>

        {{-- Ciencia Política: antesala → pasillo → lobby y mesa redonda en rosca (negociación y acuerdo) --}}
        <div class="scene scene--politics" data-section="politics" style="--accent: var(--color-accent-politics); --scene-out-delay: 1700ms">
            <div class="scene-politics__corridor" aria-hidden="true">
                @php $rooms = __('site.home.scenes.rooms'); @endphp
                <div class="scene-politics__room scene-politics__room--1"><span>{{ $rooms[0] }}</span></div>
                <div class="scene-politics__room scene-politics__room--2"><span>{{ $rooms[1] }}</span></div>
                <div class="scene-politics__room scene-politics__room--3"><span>{{ $rooms[2] }}</span></div>
            </div>
            {{-- Mesa redonda en rosca en el lobby: seis personas (un color cada una) y acuerdo central --}}
            <svg class="scene-politics__rosette" viewBox="0 0 1200 800" preserveAspectRatio="xMidYMid meet" fill="none" aria-hidden="true">
                <path class="scene-politics__rosette-ring" d="M600 168a232 232 0 1 1 0 464 232 232 0 1 1 0-464Zm0 116a116 116 0 1 0 0 232 116 116 0 1 0 0-232Z" fill-rule="evenodd" />
                <path class="scene-politics__rosette-diamond politics-agreement" d="M600 346 654 400 600 454 546 400Z" stroke="none" />
                <circle class="scene-politics__rosette-dot politics-party-1" style="--i: 0" cx="600" cy="114" r="38" stroke="none" />
                <circle class="scene-politics__rosette-dot politics-party-2" style="--i: 1" cx="847.68" cy="257" r="38" stroke="none" />
                <circle class="scene-politics__rosette-dot politics-party-3" style="--i: 2" cx="847.68" cy="543" r="38" stroke="none" />
                <circle class="scene-politics__rosette-dot politics-party-4" style="--i: 3" cx="600" cy="686" r="38" stroke="none" />
                <circle class="scene-politics__rosette-dot politics-party-5" style="--i: 4" cx="352.32" cy="543" r="38" stroke="none" />
                <circle class="scene-politics__rosette-dot politics-party-6" style="--i: 5" cx="352.32" cy="257" r="38" stroke="none" />
            </svg>
            <p class="scene__caption scene-politics__caption font-serif">{{ __('site.home.scenes.politics_caption') }} <span>{{ __('site.home.scenes.politics_sub') }}</span></p>
        </div>
    </div>

    <script>
        (() => {
            const transition = document.getElementById('path-transition');
            if (!transition) return;

            const panels = document.querySelectorAll('.path-panel');
            const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
            const durations = { music: 1620, dev: 1130, politics: 1930 };
            let busy = false;

            panels.forEach((panel) => {
                panel.addEventListener('click', (event) => {
                    if (reduceMotion.matches || busy) return;
                    if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;

                    const scene = panel.dataset.section;
                    const href = panel.getAttribute('href');
                    if (!scene || !href || !(scene in durations)) return;

                    event.preventDefault();
                    busy = true;
                    transition.dataset.scene = scene;
                    transition.classList.add('is-active');

                    window.setTimeout(() => {
                        window.location.href = href;
                    }, durations[scene]);
                });
            });

            window.addEventListener('pageshow', (event) => {
                if (event.persisted) {
                    transition.classList.remove('is-active');
                    transition.dataset.scene = '';
                    busy = false;
                }
            });
        })();
    </script>
</x-layouts.gate>
