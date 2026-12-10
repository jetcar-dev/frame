<div {{ $attributes->class(['jds-chart', 'jds-polar-chart', 'jds-pie-chart'])->merge([
    'data-slot' => 'pie-chart',
    'data-jds-chart' => '',
    'data-chart-animated' => $animated ? 'true' : null,
    'role' => 'group',
    'aria-label' => $attributes->has('aria-labelledby') ? null : '원형 차트',
]) }}>
    <div class="jds-chart__plot jds-polar-chart__plot" style="--jds-polar-chart-width:{{ $plotWidth }};--jds-polar-chart-height:{{ $plotHeight }}px">
        <svg class="jds-polar-chart__svg" viewBox="{{ $viewBox }}" role="group"
            style="--jds-pie-sweep-start:{{ $sweepStart }}deg"
            @if ($sweepCounterclockwise) data-sweep-counterclockwise @endif>
            @foreach ($sectors as $index => $sector)
                <g
                    data-chart-index="{{ $index }}"
                    data-chart-label="{{ $sector['label'] }}"
                    data-chart-values="{{ $sector['values'] }}"
                    role="img"
                    tabindex="-1"
                    aria-label="{{ $sector['label'] }}: {{ $sector['value'] }}"
                    class="jds-polar-chart__item"
                >
                    <path
                        d="{{ $sector['path'] }}"
                        @if ($sector['strokeWidth'] !== null)
                            fill="none"
                            stroke="{{ $sector['color'] }}"
                            stroke-width="{{ $sector['strokeWidth'] }}"
                            stroke-linecap="round"
                        @else
                            fill="{{ $sector['color'] }}"
                        @endif
                        class="jds-pie-chart__slice"
                    />
                    <circle cx="{{ $sector['x'] }}" cy="{{ $sector['y'] }}" r="0.5" class="jds-polar-chart__anchor" data-chart-anchor="" />
                </g>
                @if ($sector['hasLabel'])
                    <path d="{{ $sector['line'] }}" class="jds-pie-chart__label-line" aria-hidden="true" />
                    <text x="{{ $sector['labelX'] }}" y="{{ $sector['labelY'] }}" text-anchor="{{ $sector['labelSide'] }}" class="jds-polar-chart__label" aria-hidden="true">{{ $sector['label'] }}</text>
                @endif
            @endforeach
        </svg>
        @include('jds::components.polar-chart.center')
        @include('jds::components.polar-chart.tooltip', ['hideTooltipLabel' => true])
    </div>
    {{ $slot }}
</div>
