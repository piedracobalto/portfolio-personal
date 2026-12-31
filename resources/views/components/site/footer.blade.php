@props(['settings' => [], 'section' => null, 'profile' => null])

@php
    $email = $profile?->contact_email ?: ($settings['contact_email'] ?? null);
    $github = $profile?->contact_github_url ?: ($settings['github_url'] ?? null);
    $linkedin = $profile?->contact_linkedin_url ?: ($settings['linkedin_url'] ?? null);
    $socialLinks = $profile?->socialLinks ?? collect();

    $defaults = $section?->footer() ?? [
        'heading' => __('site.footer.contact'),
        'text' => '',
        'tagline' => '',
    ];

    $footer = [
        'heading' => filled($profile?->footer_heading) ? $profile->footer_heading : $defaults['heading'],
        'text' => filled($profile?->footer_text) ? $profile->footer_text : $defaults['text'],
        'tagline' => filled($profile?->footer_tagline) ? $profile->footer_tagline : $defaults['tagline'],
    ];
@endphp

<footer id="contacto" class="surface-tinted-soft border-t border-white/10">
    <div class="mx-auto grid max-w-[1120px] gap-12 px-6 py-14 md:grid-cols-12 md:px-8 md:py-20">
        <div class="md:col-span-7">
            <x-kicker class="text-(--accent-text)">
                {{ $section ? __('site.footer.contact_section', ['section' => $section->shortLabel()]) : __('site.footer.contact') }}
            </x-kicker>

            <h2 @class([
                'mt-4 font-serif text-3xl leading-tight tracking-[-0.01em] text-paper md:text-4xl',
                'italic' => $section === \App\Enums\Section::Music,
            ])>
                {{ $footer['heading'] }}
            </h2>

            @if (filled($footer['text']))
                <p class="mt-4 max-w-xl text-paper/65">
                    {{ $footer['text'] }}
                </p>
            @endif

            <ul class="mt-8 flex flex-col gap-2 font-mono text-sm">
                @if ($email)
                    <li>
                        <a href="mailto:{{ $email }}" class="text-paper underline decoration-white/25 underline-offset-4 transition-colors hover:text-(--accent-text) hover:decoration-(--accent-text)">
                            {{ $email }}
                        </a>
                    </li>
                @endif

                @if ($github)
                    <li>
                        <a href="{{ $github }}" target="_blank" rel="noopener noreferrer" class="text-paper underline decoration-white/25 underline-offset-4 transition-colors hover:text-(--accent-text) hover:decoration-(--accent-text)">
                            GitHub <span aria-hidden="true">↗</span>
                        </a>
                    </li>
                @endif

                @if ($linkedin)
                    <li>
                        <a href="{{ $linkedin }}" target="_blank" rel="noopener noreferrer" class="text-paper underline decoration-white/25 underline-offset-4 transition-colors hover:text-(--accent-text) hover:decoration-(--accent-text)">
                            LinkedIn <span aria-hidden="true">↗</span>
                        </a>
                    </li>
                @endif

                @foreach ($socialLinks as $link)
                    <li>
                        <a href="{{ $link->url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-paper underline decoration-white/25 underline-offset-4 transition-colors hover:text-(--accent-text) hover:decoration-(--accent-text)">
                            <x-social-icon :platform="$link->platform" />
                            {{ $link->platform->label() }}
                            <span aria-hidden="true">↗</span>
                        </a>
                    </li>
                @endforeach

                @if (! $email && ! $github && ! $linkedin && $socialLinks->isEmpty())
                    <li class="text-paper/55">{{ __('site.footer.contact_pending') }}</li>
                @endif
            </ul>
        </div>

        <div class="flex flex-col gap-6 md:col-span-5 md:items-end md:justify-between md:text-right">
            <p class="font-serif text-lg text-paper">Pedro Cuomo Ghio</p>
            @if (filled($footer['tagline']))
                <p class="max-w-xs text-sm leading-relaxed text-paper/60">
                    {{ $footer['tagline'] }}
                </p>
            @endif
            <p class="font-mono text-[0.7rem] tracking-[0.04em] text-paper/55">
                {{ __('site.footer.credit') }}
                <a href="https://github.com/piedracobalto/portfolio-personal" target="_blank" rel="noopener noreferrer" class="text-paper underline decoration-white/25 underline-offset-4 transition-colors hover:text-(--accent-text) hover:decoration-(--accent-text)">GitHub</a>
            </p>
        </div>
    </div>
</footer>
