@php
    $shares = [
        ['Chrome', 62, 'oklch(0.74039 0.194983 253.825)'],
        ['Safari', 19, 'var(--jds-accent)'],
        ['Firefox', 10, 'oklch(0.50039 0.194983 253.825)'],
        ['Edge', 9, 'oklch(0.38039 0.194983 253.825)'],
    ];
    $angle = 0;
    $point = static fn (float $angle) => sprintf('%.3F %.3F', 100 + 80 * cos($angle), 100 - 80 * sin($angle));
@endphp
<x-jds::widget as="section" aria-label="Browser Usage" style="width:min(100%,360px)">
    <x-jds::widget.header><x-jds::widget.title>Browser Usage</x-jds::widget.title></x-jds::widget.header>
    <x-jds::widget.content style="display:flex;flex-direction:column;align-items:center;gap:16px">
        <svg viewBox="0 0 200 200" width="200" height="200" role="img" aria-label="Chrome 62%, Safari 19%, Firefox 10%, Edge 9%" style="max-width:100%;display:block">
            @foreach ($shares as [$browser, $value, $color])
                @php
                    $angleEnd = $angle + 2 * M_PI * $value / 100;
                @endphp
                <path d="M {{ $point($angle) }} A 80 80 0 {{ $value > 50 ? 1 : 0 }} 0 {{ $point($angleEnd) }} L 100 100 Z" fill="{{ $color }}" stroke="var(--jds-surface)" stroke-linejoin="round"><title>{{ $browser }}: {{ $value }}%</title></path>
                @php
                    $angle = $angleEnd;
                @endphp
            @endforeach
        </svg>
        <x-jds::widget.legend style="justify-content:center">
            @foreach ($shares as [$browser, $value, $color])
                <x-jds::widget.legend-item :$color>{{ $browser }}</x-jds::widget.legend-item>
            @endforeach
        </x-jds::widget.legend>
    </x-jds::widget.content>
</x-jds::widget>
