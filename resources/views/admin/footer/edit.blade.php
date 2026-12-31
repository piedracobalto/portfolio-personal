<x-layouts.admin :title="'Footer · '.$section->shortLabel()" :section="$section">
    <p class="font-mono text-[0.68rem] uppercase tracking-[0.2em] text-(--accent-text)">Footer y contacto · {{ $section->label() }}</p>
    <h1 class="mt-2 font-serif text-3xl tracking-[-0.015em] text-paper">Footer de la sección</h1>

    @include('admin.partials.section-nav', ['section' => $section])

    <form method="POST" action="{{ route('admin.footer.update', $section->value) }}" class="space-y-8">
        @csrf
        @method('PUT')

        <fieldset class="space-y-5">
            <legend class="font-mono text-[0.68rem] uppercase tracking-[0.18em] text-(--accent-text)">Español</legend>
            <x-admin.field name="footer_heading" label="Titular" :value="$profile?->footer_heading" required />
            <x-admin.field name="footer_text" label="Texto de contacto" type="textarea" :rows="3" :value="$profile?->footer_text" required />
            <x-admin.field name="footer_tagline" label="Bajada" type="textarea" :rows="2" :value="$profile?->footer_tagline" />
        </fieldset>

        <fieldset class="space-y-5 border-t border-white/10 pt-6">
            <legend class="font-mono text-[0.68rem] uppercase tracking-[0.18em] text-paper/45">English (opcional)</legend>
            <x-admin.field name="footer_heading_en" label="Heading" :value="$profile?->getRawOriginal('footer_heading_en')" />
            <x-admin.field name="footer_text_en" label="Contact text" type="textarea" :rows="3" :value="$profile?->getRawOriginal('footer_text_en')" />
            <x-admin.field name="footer_tagline_en" label="Tagline" type="textarea" :rows="2" :value="$profile?->getRawOriginal('footer_tagline_en')" />
        </fieldset>

        <fieldset class="space-y-5 border-t border-white/10 pt-6">
            <legend class="font-mono text-[0.68rem] uppercase tracking-[0.18em] text-(--accent-text)">Contacto de esta sección</legend>
            <p class="font-mono text-[0.7rem] text-paper/45">
                El mail de contacto de esta sección se muestra en su footer. Si lo dejás vacío se usa el mail principal del sitio
                @if ($mainEmail) ({{ $mainEmail }}) @endif
                — se cambia en <a href="{{ route('admin.settings.edit') }}" class="text-(--accent-text) underline decoration-1 underline-offset-4">Ajustes</a>. Los enlaces vacíos también caen a los generales.
            </p>
            <div class="grid gap-5 md:grid-cols-3">
                <x-admin.field name="contact_email" label="Mail de contacto de esta sección" type="email" :value="$profile?->contact_email" placeholder="{{ $mainEmail }}" />
                <x-admin.field name="contact_github_url" label="GitHub URL" type="url" :value="$profile?->contact_github_url" />
                <x-admin.field name="contact_linkedin_url" label="LinkedIn URL" type="url" :value="$profile?->contact_linkedin_url" />
            </div>
        </fieldset>

        <div class="border-t border-white/10 pt-6">
            <button type="submit" class="border border-(--accent-text) bg-(--accent-text) px-5 py-2.5 font-mono text-[0.72rem] uppercase tracking-[0.16em] text-ink transition-colors hover:bg-transparent hover:text-(--accent-text)">
                Guardar footer
            </button>
        </div>
    </form>

    <section class="mt-12 border-t border-white/10 pt-10" aria-labelledby="social-links-title">
        <p class="font-mono text-[0.68rem] uppercase tracking-[0.2em] text-(--accent-text)">Redes sociales · {{ $section->label() }}</p>
        <h2 id="social-links-title" class="mt-2 font-serif text-2xl text-paper">Redes sociales de la sección</h2>
        <p class="mt-2 max-w-2xl text-sm text-paper/60">
            Agregá tus enlaces de YouTube, Instagram o X. Se muestran en el footer de esta sección con el logo de cada red.
        </p>

        <div class="mt-6 space-y-5">
            @forelse ($socialLinks as $link)
                <article class="border border-white/10 bg-black/15 p-5">
                    <div class="flex items-center gap-2 font-mono text-[0.68rem] uppercase tracking-[0.16em] text-(--accent-text)">
                        <x-social-icon :platform="$link->platform" />
                        {{ $link->platform->label() }}
                    </div>

                    <form method="POST" action="{{ route('admin.footer.social-links.update', [$section->value, $link->getKey()]) }}" class="mt-4 space-y-5">
                        @csrf
                        @method('PUT')

                        <div class="grid gap-5 md:grid-cols-[minmax(0,12rem)_1fr]">
                            <label class="block">
                                <span class="font-mono text-[0.68rem] uppercase tracking-[0.14em] text-paper/55">Red <span class="text-(--accent-text)" aria-hidden="true">*</span></span>
                                <select name="platform" required class="mt-2 w-full rounded border border-white/15 bg-black/20 px-3 py-2 text-sm text-paper outline-none focus:border-(--accent-text)">
                                    @foreach ($platforms as $platform)
                                        <option value="{{ $platform->value }}" @selected(old('platform', $link->platform->value) === $platform->value)>{{ $platform->label() }}</option>
                                    @endforeach
                                </select>
                                @error('platform') <p class="mt-1 font-mono text-[0.7rem] text-red-400">{{ $message }}</p> @enderror
                            </label>

                            <x-admin.field name="url" label="URL" type="url" :value="$link->url" required />
                        </div>

                        <button type="submit" class="border border-(--accent-text) px-4 py-2 font-mono text-[0.68rem] uppercase tracking-[0.14em] text-(--accent-text) transition-colors hover:bg-(--accent-text) hover:text-ink">
                            Guardar red social
                        </button>
                    </form>

                    <form method="POST" action="{{ route('admin.footer.social-links.destroy', [$section->value, $link->getKey()]) }}" data-confirm="¿Eliminar esta red social?" class="mt-4 flex justify-end border-t border-white/10 pt-3">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="font-mono text-[0.68rem] uppercase tracking-[0.12em] text-red-400 hover:text-red-300">Eliminar</button>
                    </form>
                </article>
            @empty
                <p class="font-mono text-xs text-paper/50">Todavía no hay redes sociales agregadas.</p>
            @endforelse
        </div>

        <form method="POST" action="{{ route('admin.footer.social-links.store', $section->value) }}" class="mt-8 space-y-5 border border-dashed border-white/10 p-5">
            @csrf
            <h3 class="font-serif text-xl text-paper">Agregar red social</h3>

            <div class="grid gap-5 md:grid-cols-[minmax(0,12rem)_1fr]">
                <label class="block">
                    <span class="font-mono text-[0.68rem] uppercase tracking-[0.14em] text-paper/55">Red <span class="text-(--accent-text)" aria-hidden="true">*</span></span>
                    <select name="platform" required class="mt-2 w-full rounded border border-white/15 bg-black/20 px-3 py-2 text-sm text-paper outline-none focus:border-(--accent-text)">
                        @foreach ($platforms as $platform)
                            <option value="{{ $platform->value }}" @selected(old('platform', $platforms[0]->value ?? '') === $platform->value)>{{ $platform->label() }}</option>
                        @endforeach
                    </select>
                    @error('platform') <p class="mt-1 font-mono text-[0.7rem] text-red-400">{{ $message }}</p> @enderror
                </label>

                <x-admin.field name="url" label="URL" type="url" required />
            </div>

            <button type="submit" class="border border-(--accent-text) bg-(--accent-text) px-5 py-2.5 font-mono text-[0.72rem] uppercase tracking-[0.16em] text-ink transition-colors hover:bg-transparent hover:text-(--accent-text)">
                Agregar red social
            </button>
        </form>
    </section>
</x-layouts.admin>
