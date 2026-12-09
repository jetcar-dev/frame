@php
    $axisLabels = ['09/03', '09/06', '09/09', '09/12', '09/15', '09/18', '09/21', '09/24', '09/27', '09/30'];
    $scaleLabels = ['0', '450', '900', '1350', '1800'];
    $series = [[680, 1150, 1470, 1130, 560, 470, 960, 1200, 1120, 1060, 780, 930, 950, 1050, 1740, 940, 1570, 1250, 930, 1280, 1180, 1320, 950, 980, 680, 510, 960, 860, 630, 380]];
    $limit = 1800;
    $colors = ['var(--jds-accent)'];
    $height = 220;
    $floor = $height - 30;
    $plotStart = 40;
    $plotEnd = 468;
@endphp

<x-jds::widget as="section" aria-label="Requests Over Time" style="width:min(100%,520px)">
    <x-jds::widget.header>
        <x-jds::widget.title>Requests Over Time</x-jds::widget.title>
        <x-jds::widget.legend>
            <x-jds::widget.legend-item :color="$colors[0]">Requests</x-jds::widget.legend-item>
        </x-jds::widget.legend>
    </x-jds::widget.header>
    <x-jds::widget.content>
        <svg viewBox="0 0 476 {{ $height }}" preserveAspectRatio="none" role="img" aria-label="Requests Over Time sample chart" style="display:block;width:100%;height:{{ $height }}px;overflow:visible">
            @foreach ($scaleLabels as $label)
                @php
                    $y = $floor - ($floor - 8) * $loop->index / 4;
                @endphp
                <line x1="{{ $plotStart }}" x2="{{ $plotEnd }}" y1="{{ $y }}" y2="{{ $y }}" stroke="var(--jds-separator)" stroke-dasharray="3 3" />
                <text x="{{ $plotStart - 8 }}" y="{{ $y + 4 }}" text-anchor="end" fill="var(--jds-muted)" font-size="11">{{ $label }}</text>
            @endforeach
            @foreach ($axisLabels as $label)
                <text x="{{ min(461, 75.67 + 42.8 * $loop->index) }}" y="{{ $height - 16 }}" text-anchor="middle" fill="var(--jds-muted)" font-size="11">{{ $label }}</text>
            @endforeach
            @foreach ($series[0] as $value)
                @php
                    $barHeight = ($floor - 8) * $value / $limit;
                    $x = 41.43 + 14.27 * $loop->index;
                @endphp
                <path d="M {{ $x }} {{ $floor }} v {{ -max(0, $barHeight - 2) }} q 0 -2 2 -2 h 7 q 2 0 2 2 V {{ $floor }} Z" fill="{{ $colors[0] }}"><title>Day {{ $loop->iteration }}: {{ $value }} requests</title></path>
            @endforeach
        </svg>
    </x-jds::widget.content>
</x-jds::widget>
