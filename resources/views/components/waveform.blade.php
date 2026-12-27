@props(['seed' => 'default', 'bars' => 24])

@php
    $count = max(4, (int) $bars);
    $hash = crc32((string) $seed);
    $heights = [];

    for ($i = 0; $i < $count; $i++) {
        $noise = (($hash >> (($i * 5) % 24)) & 0x3F) / 63;
        $envelope = 0.42 + 0.58 * sin(M_PI * ($i + 0.5) / $count);
        $heights[] = max(16, (int) round((22 + $noise * 78) * $envelope));
    }
@endphp

<span {{ $attributes->class(['waveform inline-flex items-center gap-[3px]']) }} aria-hidden="true">
    @foreach ($heights as $index => $height)
        <span class="waveform__bar" style="height: {{ $height }}%; --i: {{ $index }}"></span>
    @endforeach
</span>
