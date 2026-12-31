<x-layouts.admin title="Ajustes">
    <p class="font-mono text-[0.68rem] uppercase tracking-[0.2em] text-paper/45">Sitio · Core</p>
    <h1 class="mt-2 font-serif text-3xl tracking-[-0.015em] text-paper">Ajustes generales</h1>
    <p class="mt-2 max-w-2xl text-sm text-paper/60">
        Definí el mail principal del sitio y el mail de contacto de cada sección. Si una sección queda vacía, usa el mail principal.
    </p>

    <form method="POST" action="{{ route('admin.settings.update') }}" class="mt-8 max-w-3xl space-y-8 border-t border-white/10 pt-6">
        @csrf
        @method('PUT')

        <fieldset class="space-y-5">
            <legend class="font-mono text-[0.68rem] uppercase tracking-[0.18em] text-(--accent-text)">Mail principal</legend>
            <x-admin.field name="contact_email" label="Mail principal del sitio (fallback)" type="email" :value="$settings['contact_email'] ?? null" />
        </fieldset>

        <fieldset class="space-y-5 border-t border-white/10 pt-6">
            <legend class="font-mono text-[0.68rem] uppercase tracking-[0.18em] text-(--accent-text)">Mails de contacto por sección</legend>
            <p class="font-mono text-[0.7rem] text-paper/45">Cada sección puede tener su propio mail visible en el footer. Dejalo vacío para usar el mail principal.</p>

            <div class="grid gap-5 md:grid-cols-3">
                @foreach (\App\Enums\Section::cases() as $section)
                    <label class="block">
                        <span class="font-mono text-[0.68rem] uppercase tracking-[0.14em] text-paper/55">{{ $section->shortLabel() }}</span>
                        <input type="email" name="section_emails[{{ $section->value }}]"
                               value="{{ old('section_emails.'.$section->value, $sectionContacts[$section->value] ?? null) }}"
                               placeholder="{{ $settings['contact_email'] ?? '' }}"
                               class="mt-2 w-full rounded border border-white/15 bg-black/20 px-3 py-2 text-sm text-paper outline-none transition-colors focus:border-(--accent-text)">
                        @error('section_emails.'.$section->value)
                            <p class="mt-1 font-mono text-[0.7rem] text-red-400">{{ $message }}</p>
                        @enderror
                    </label>
                @endforeach
            </div>
        </fieldset>

        <fieldset class="space-y-5 border-t border-white/10 pt-6">
            <legend class="font-mono text-[0.68rem] uppercase tracking-[0.18em] text-(--accent-text)">Redes generales</legend>
            <x-admin.field name="github_url" label="GitHub URL" type="url" :value="$settings['github_url'] ?? null" />
            <x-admin.field name="linkedin_url" label="LinkedIn URL" type="url" :value="$settings['linkedin_url'] ?? null" />
        </fieldset>

        <div class="border-t border-white/10 pt-6">
            <button type="submit" class="border border-(--accent-text) bg-(--accent-text) px-5 py-2.5 font-mono text-[0.72rem] uppercase tracking-[0.16em] text-ink transition-colors hover:bg-transparent hover:text-(--accent-text)">
                Guardar ajustes
            </button>
        </div>
    </form>
</x-layouts.admin>
