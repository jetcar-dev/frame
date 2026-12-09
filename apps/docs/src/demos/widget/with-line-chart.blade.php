@php
    $axisLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    $scaleLabels = ['0', '6k', '11k', '17k', '22k'];
    $series = [[2, 15, 8, 14, 15, 8, 18, 18, 20, 17, 22, 15], [1, 10, 12, 14, 8, 9, 12, 10, 5, 12, 18, 9]];
    $limit = 22;
    $colors = ['var(--jds-accent)', 'oklch(0.38039 0.194983 253.825)'];
    $height = 200;
    $floor = $height - 30;
    $plotStart = 30;
    $plotEnd = 468;
@endphp

<x-jds::widget as="section" aria-label="Traffic Sources" style="width:min(100%,520px)">
    <x-jds::widget.header>
        <x-jds::widget.title>Traffic Sources</x-jds::widget.title>
        <x-jds::widget.legend>
            <x-jds::widget.legend-item :color="$colors[0]">Organic</x-jds::widget.legend-item>
            <x-jds::widget.legend-item :color="$colors[1]">Paid Ads</x-jds::widget.legend-item>
        </x-jds::widget.legend>
    </x-jds::widget.header>
    <x-jds::widget.content>
        <svg viewBox="0 0 476 {{ $height }}" preserveAspectRatio="none" role="img" aria-label="Traffic Sources sample chart" style="display:block;width:100%;height:{{ $height }}px;overflow:visible">
            @foreach ($scaleLabels as $label)
                @php
                    $y = $floor - ($floor - 8) * $loop->index / 4;
                @endphp
                <line x1="{{ $plotStart }}" x2="{{ $plotEnd }}" y1="{{ $y }}" y2="{{ $y }}" stroke="var(--jds-separator)" stroke-dasharray="3 3" />
                <text x="{{ $plotStart - 8 }}" y="{{ $y + 4 }}" text-anchor="end" fill="var(--jds-muted)" font-size="11">{{ $label }}</text>
            @endforeach
            @foreach ($axisLabels as $label)
                <text x="{{ min(461, $plotStart + ($plotEnd - $plotStart) * $loop->index / 11) }}" y="{{ $height - 16 }}" text-anchor="middle" fill="var(--jds-muted)" font-size="11">{{ $label }}</text>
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
