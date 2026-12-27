@props(['path'])

<div class="flex items-center justify-between gap-4 border-b border-white/10 bg-black/25 px-4 py-2.5 font-mono text-[0.68rem] text-paper/45">
    <span class="flex items-center gap-1.5" aria-hidden="true">
        <span class="h-2 w-2 rounded-full bg-(--accent)"></span>
        <span class="h-2 w-2 rounded-full bg-white/20"></span>
        <span class="h-2 w-2 rounded-full bg-white/20"></span>
    </span>
    <span class="truncate">{{ $path }}</span>
    <span class="hidden sm:inline">UTF-8 · LF</span>
</div>
