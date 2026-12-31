<x-layouts.admin title="Contactos">
    <p class="font-mono text-[0.68rem] uppercase tracking-[0.2em] text-paper/45">Sitio · Core</p>
    <h1 class="mt-2 font-serif text-3xl tracking-[-0.015em] text-paper">Mensajes de contacto</h1>

    <div class="mt-8 border-t border-white/10">
        @forelse ($messages as $message)
            <article class="grid gap-4 border-b border-white/10 py-6 md:grid-cols-12 md:gap-6">
                <div class="md:col-span-8">
                    <p class="font-mono text-[0.65rem] uppercase tracking-[0.14em] {{ $message->read_at === null ? 'text-(--accent-text)' : 'text-paper/40' }}">
                        {{ $message->read_at === null ? 'Sin leer' : 'Leído' }}
                        · {{ $message->created_at?->format('d/m/Y H:i') }}
                        @if ($message->topic) · {{ $message->topic }} @endif
                    </p>
                    <h2 class="mt-1 font-serif text-xl text-paper">
                        {{ $message->subject ?: 'Sin asunto' }}
                    </h2>
                    <p class="mt-1 font-mono text-xs text-paper/55">
                        {{ $message->name }} ·
                        @php $safeEmail = filter_var($message->email, FILTER_VALIDATE_EMAIL); @endphp
                        @if ($safeEmail)
                            <a href="mailto:{{ $safeEmail }}" class="text-(--accent-text) underline decoration-1 underline-offset-4">{{ $message->email }}</a>
                        @else
                            <span>{{ $message->email }}</span>
                        @endif
                    </p>
                    <p class="mt-3 whitespace-pre-line text-sm leading-relaxed text-paper/70">{{ $message->body }}</p>
                </div>

                <div class="flex flex-wrap items-start gap-x-4 gap-y-2 font-mono text-[0.68rem] uppercase tracking-[0.12em] md:col-span-4 md:justify-end">
                    <form method="POST" action="{{ route('admin.contacts.toggle', $message->getKey()) }}">
                        @csrf
                        <button type="submit" class="text-paper/60 underline decoration-1 underline-offset-4 hover:text-paper">
                            {{ $message->read_at === null ? 'Marcar leído' : 'Marcar no leído' }}
                        </button>
                    </form>

                    <form method="POST" action="{{ route('admin.contacts.destroy', $message->getKey()) }}" data-confirm="¿Eliminar este mensaje?">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-400 underline decoration-1 underline-offset-4 hover:text-red-300">Eliminar</button>
                    </form>
                </div>
            </article>
        @empty
            <p class="py-10 font-mono text-xs text-paper/50">Todavía no hay mensajes de contacto.</p>
        @endforelse
    </div>

    @if ($messages->hasPages())
        <nav class="mt-6 flex items-center justify-between gap-4 font-mono text-[0.68rem] uppercase tracking-[0.12em]" aria-label="Paginación">
            @if ($messages->onFirstPage())
                <span class="text-paper/30">Anteriores</span>
            @else
                <a href="{{ $messages->previousPageUrl() }}" class="text-(--accent-text) underline decoration-1 underline-offset-4 hover:text-paper">Anteriores</a>
            @endif

            <span class="text-paper/40">{{ $messages->currentPage() }} / {{ $messages->lastPage() }}</span>

            @if ($messages->hasMorePages())
                <a href="{{ $messages->nextPageUrl() }}" class="text-(--accent-text) underline decoration-1 underline-offset-4 hover:text-paper">Siguientes</a>
            @else
                <span class="text-paper/30">Siguientes</span>
            @endif
        </nav>
    @endif
</x-layouts.admin>
