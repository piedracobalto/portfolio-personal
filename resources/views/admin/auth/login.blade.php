<x-layouts.admin title="Ingresar">
    <div class="mx-auto max-w-md">
        <p class="font-mono text-[0.68rem] uppercase tracking-[0.2em] text-paper/45">Panel de administración</p>
        <h1 class="mt-3 font-serif text-3xl tracking-[-0.015em] text-paper">Ingresar</h1>
        <p class="mt-2 text-sm text-paper/60">Acceso privado para administrar el contenido de las tres secciones.</p>

        <form method="POST" action="{{ route('admin.login.store') }}" class="mt-8 space-y-5">
            @csrf
            <x-admin.field name="login" label="Usuario o email" type="text" required autocomplete="username" />
            <x-admin.field name="password" label="Contraseña" type="password" required autocomplete="current-password" />

            <label class="flex items-center gap-2 font-mono text-[0.7rem] uppercase tracking-[0.12em] text-paper/55">
                <input type="checkbox" name="remember" value="1" class="h-4 w-4 accent-(--accent-text)" @checked(old('remember'))>
                Recordarme
            </label>

            <button type="submit" class="inline-flex items-center justify-center border border-(--accent-text) bg-(--accent-text) px-5 py-2.5 font-mono text-[0.72rem] uppercase tracking-[0.16em] text-ink transition-colors hover:bg-transparent hover:text-(--accent-text)">
                Entrar
            </button>
        </form>
    </div>
</x-layouts.admin>
