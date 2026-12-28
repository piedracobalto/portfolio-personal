@props(['name', 'label', 'value' => null, 'type' => 'text', 'required' => false, 'rows' => 6, 'placeholder' => null])

<label class="block">
    <span class="font-mono text-[0.68rem] uppercase tracking-[0.14em] text-paper/55">
        {{ $label }}@if ($required) <span class="text-(--accent-text)" aria-hidden="true">*</span>@endif
    </span>

    @if ($type === 'textarea')
        <textarea name="{{ $name }}" rows="{{ $rows }}" placeholder="{{ $placeholder }}" @required($required)
            class="mt-2 w-full rounded border border-white/15 bg-black/20 px-3 py-2 text-sm leading-relaxed text-paper outline-none transition-colors focus:border-(--accent-text)">{{ old($name, $value) }}</textarea>
    @else
        <input type="{{ $type }}" name="{{ $name }}" value="{{ old($name, $value) }}" placeholder="{{ $placeholder }}" @required($required)
            class="mt-2 w-full rounded border border-white/15 bg-black/20 px-3 py-2 text-sm text-paper outline-none transition-colors focus:border-(--accent-text)">
    @endif

    @error($name)
        <p class="mt-1 font-mono text-[0.7rem] text-red-400">{{ $message }}</p>
    @enderror
</label>
