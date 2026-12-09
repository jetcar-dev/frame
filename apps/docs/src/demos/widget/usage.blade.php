@php
    $axisLabels = ['09/03', '09/06', '09/09', '09/12', '09/15', '09/18', '09/21', '09/24', '09/27', '09/30'];
    $scaleLabels = ['0', '35k', '70k', '105k', '140k'];
    $series = [[35, 80, 130, 140, 15, 50, 65, 70, 60, 40, 55, 75, 50, 45, 90, 95, 110, 60, 55, 70, 60, 55, 65, 50, 45, 55, 40, 35, 30, 28], [22, 35, 48, 50, 5, 30, 35, 40, 45, 15, 28, 35, 30, 25, 40, 45, 48, 30, 25, 20, 22, 18, 25, 15, 18, 20, 15, 12, 10, 8]];
    $limit = 140;
    $colors = ['oklch(0.74039 0.194983 253.825)', 'oklch(0.38039 0.194983 253.825)'];
    $height = 220;
    $floor = $height - 30;
    $plotStart = 40;
    $plotEnd = 468;
@endphp

<x-jds::widget as="section" aria-label="Tokens Over Time" style="width:min(100%,520px)">
    <x-jds::widget.header>
        <x-jds::widget.title>Tokens Over Time</x-jds::widget.title>
        <x-jds::widget.legend>
            <x-jds::widget.legend-item :color="$colors[0]">Input</x-jds::widget.legend-item>
            <x-jds::widget.legend-item :color="$colors[1]">Output</x-jds::widget.legend-item>
        </x-jds::widget.legend>
    </x-jds::widget.header>
    <x-jds::widget.content>
        <svg viewBox="0 0 476 {{ $height }}" preserveAspectRatio="none" role="img" aria-label="Tokens Over Time sample chart" style="display:block;width:100%;height:{{ $height }}px;overflow:visible">
            @foreach ($scaleLabels as $label)
                @php
                    $y = $floor - ($floor - 8) * $loop->index / 4;
                @endphp
                <line x1="{{ $plotStart }}" x2="{{ $plotEnd }}" y1="{{ $y }}" y2="{{ $y }}" stroke="var(--jds-separator)" stroke-dasharray="3 3" />
                <text x="{{ $plotStart - 8 }}" y="{{ $y + 4 }}" text-anchor="end" fill="var(--jds-muted)" font-size="11">{{ $label }}</text>
            @endforeach
            @foreach ($axisLabels as $label)
                <text x="{{ min(461, $plotStart + (2 + 3 * $loop->index) * ($plotEnd - $plotStart) / 29) }}" y="{{ $height - 16 }}" text-anchor="middle" fill="var(--jds-muted)" font-size="11">{{ $label }}</text>
            @endforeach
            @foreach ($series as $index => $values)
                @php
                    $points = [];
                    foreach ($values as $i => $value) {
                        $points[] = [$plotStart + ($plotEnd - $plotStart) * $i / (count($values) - 1), $floor - ($floor - 8) * $value / $limit];
                    }
                    $path = 'M'.implode(' ', $points[0]);
                    for ($i = 1; $i < count($points); $i++) {
                        [$x, $y] = $points[$i];
                        [$px, $py] = $points[$i - 1];
                        $mid = ($x + $px) / 2;
                        $path .= " C{$mid} {$py} {$mid} {$y} {$x} {$y}";
                    }
                @endphp
                <path d="{{ $path }}" fill="none" stroke="{{ $colors[$index] }}" stroke-width="2" vector-effect="non-scaling-stroke" />
                @foreach ($points as [$x, $y])
                    <circle cx="{{ $x }}" cy="{{ $y }}" r="5" fill="transparent"><title>{{ $values[$loop->index] }}k</title></circle>
                @endforeach
            @endforeach
        </svg>
    </x-jds::widget.content>
</x-jds::widget>
