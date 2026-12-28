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
                Si dejás un campo vacío se usa el dato general del sitio. Cada sección puede tener su propio email y enlaces.
            </p>
            <div class="grid gap-5 md:grid-cols-3">
                <x-admin.field name="contact_email" label="Email" type="email" :value="$profile?->contact_email" />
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
</x-layouts.admin>
