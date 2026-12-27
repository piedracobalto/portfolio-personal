@props(['settings' => []])

@php
    $email = $settings['contact_email'] ?? null;
    $github = $settings['github_url'] ?? null;
    $linkedin = $settings['linkedin_url'] ?? null;
@endphp

<footer id="contacto" class="border-t border-line">
    <div class="mx-auto grid max-w-[1120px] gap-12 px-6 py-14 md:grid-cols-12 md:px-8 md:py-20">
        <div class="md:col-span-7">
            <x-kicker class="text-ink-soft">Contacto</x-kicker>
            <h2 class="mt-4 font-serif text-3xl leading-tight tracking-[-0.01em] md:text-4xl">Hablemos.</h2>
            <p class="mt-4 max-w-md text-ink-soft">
                Para propuestas de producción, proyectos de software o investigación, escribime.
            </p>

            <ul class="mt-8 flex flex-col gap-2 font-mono text-sm">
                @if ($email)
                    <li>
                        <a href="mailto:{{ $email }}" class="underline decoration-line underline-offset-4 transition-colors hover:decoration-ink">
                            {{ $email }}
                        </a>
                    </li>
                @endif

                @if ($github)
                    <li>
                        <a href="{{ $github }}" target="_blank" rel="noopener noreferrer" class="underline decoration-line underline-offset-4 transition-colors hover:decoration-ink">
                            GitHub <span aria-hidden="true">↗</span>
                        </a>
                    </li>
                @endif

                @if ($linkedin)
                    <li>
                        <a href="{{ $linkedin }}" target="_blank" rel="noopener noreferrer" class="underline decoration-line underline-offset-4 transition-colors hover:decoration-ink">
                            LinkedIn <span aria-hidden="true">↗</span>
                        </a>
                    </li>
                @endif

                @if (! $email && ! $github && ! $linkedin)
                    <li class="text-ink-soft">Datos de contacto en preparación.</li>
                @endif
            </ul>
        </div>

        <div class="flex flex-col gap-6 md:col-span-5 md:items-end md:justify-between md:text-right">
            <p class="font-serif text-lg">Pedro Cuomo Ghio</p>
            <p class="max-w-xs text-sm leading-relaxed text-ink-soft">
                Música y producción, desarrollo de software y ciencia política.
            </p>
            <p class="font-mono text-[0.7rem] uppercase tracking-[0.16em] text-ink-soft">
                © {{ date('Y') }} · Laravel · PostgreSQL
            </p>
        </div>
    </div>
</footer>
