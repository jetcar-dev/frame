<div {{ $attributes->class(['jds-chart', 'jds-polar-chart', 'jds-radar-chart'])->merge([
    'data-slot' => 'radar-chart',
    'data-jds-chart' => '',
    'data-chart-animated' => $animated ? 'true' : null,
    'role' => 'group',
    'aria-label' => $attributes->has('aria-labelledby') ? null : '레이더 차트',
]) }}>
    <div class="jds-chart__plot jds-polar-chart__plot" style="--jds-polar-chart-width:{{ $plotWidth }};--jds-polar-chart-height:{{ $plotHeight }}px">
        <svg class="jds-polar-chart__svg" viewBox="{{ $viewBox }}" role="group">
            <g aria-hidden="true" class="jds-radar-chart__grid">
                @foreach ($ticks as $tick)
                    @continue($loop->first)
                    @if ($grid === 'circle')
                        <circle cx="{{ $cx }}" cy="{{ $cy }}" r="{{ $tick['r'] }}" />
                    @elseif ($grid === 'polygon')
                        <polygon points="{{ $tick['nodes'] }}" />
                    @endif
                @endforeach
                @if ($showSpokes)
                    @foreach ($points as $point)
                        <line x1="{{ $cx }}" y1="{{ $cy }}" x2="{{ $point['axis'][0] }}" y2="{{ $point['axis'][1] }}" />
                    @endforeach
                @endif
            </g>
            @foreach ($datasets as $dataset)
                @continue($dataset['nodes'] === [])
                <g aria-hidden="true" class="jds-radar-chart__series">
                    <polygon
                        points="{{ implode(' ', array_map(fn ($node) => implode(',', $node), $dataset['nodes'])) }}"
                        fill="{{ $dataset['color'] }}"
                        fill-opacity="{{ $dataset['fillOpacity'] }}"
                        stroke="{{ $dataset['color'] }}"
                        stroke-width="{{ $dataset['strokeWidth'] }}"
                        @if ($dataset['dashed']) stroke-dasharray="4 4" @endif
                    />
                    @if ($dataset['dotRadius'] > 0)
                        @foreach ($dataset['nodes'] as [$x, $y])
                            <circle cx="{{ $x }}" cy="{{ $y }}" r="{{ $dataset['dotRadius'] }}" fill="{{ $dataset['color'] }}" />
                        @endforeach
                    @endif
                </g>
            @endforeach
            @foreach ($points as $index => $point)
                @if ($showAngleAxis)
                    <text x="{{ $point['labelPosition'][0] }}" y="{{ $point['labelPosition'][1] }}" text-anchor="{{ $point['textAlign'] }}" class="jds-polar-chart__label" aria-hidden="true">{{ $point['label'] }}</text>
                @endif
                <g
                    data-chart-index="{{ $index }}"
                    data-chart-label="{{ $point['label'] }}"
                    data-chart-values="{{ $point['values'] }}"
                    role="img"
                    tabindex="-1"
                    aria-label="{{ $point['aria-label'] }}"
                    class="jds-polar-chart__item jds-radar-chart__item"
                >
                    <path d="{{ $point['path'] }}" fill="transparent" class="jds-radar-chart__hit" />
                    <circle cx="{{ $point['anchor'][0] }}" cy="{{ $point['anchor'][1] }}" r="4" class="jds-radar-chart__point" data-chart-anchor="" />
                </g>
            @endforeach
            @if ($showRadiusAxis)
                @foreach ($ticks as $tick)
                    <text x="{{ $tick['label'][0] }}" y="{{ $tick['label'][1] }}" dx="3" class="jds-polar-chart__label jds-radar-chart__radius-label" aria-hidden="true">{{ $tick['value'] }}</text>
                @endforeach
            @endif
        </svg>
        @include('jds::components.polar-chart.tooltip')
    </div>
    {{ $slot }}
</div>
