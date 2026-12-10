<div {{ $attributes->class(['jds-chart', 'jds-polar-chart', 'jds-radial-chart'])->merge([
    'data-slot' => 'radial-chart',
    'data-jds-chart' => '',
    'data-chart-animated' => $animated ? 'true' : null,
    'role' => 'group',
    'aria-label' => $attributes->has('aria-labelledby') ? null : '방사형 차트',
]) }}>
    <div class="jds-chart__plot jds-polar-chart__plot" style="--jds-polar-chart-width:{{ $plotWidth }};--jds-polar-chart-height:{{ $plotHeight }}px">
        <svg class="jds-polar-chart__svg" viewBox="{{ $viewBox }}" role="group">
            @foreach ($marks as $index => $mark)
                <g
                    data-chart-index="{{ $index }}"
                    data-chart-label="{{ $mark['label'] }}"
                    data-chart-values="{{ $mark['values'] }}"
                    role="img"
                    tabindex="-1"
                    aria-label="{{ $mark['label'] }}: {{ $mark['value'] }}"
                    class="jds-polar-chart__item"
                    stroke-width="{{ $thickness }}"
                    stroke-linecap="{{ $rounded ? 'round' : 'butt' }}"
                    fill="none"
                >
                    <path d="{{ $mark['track'] }}" class="jds-radial-chart__track" data-visible="{{ $showTrack ? 'true' : 'false' }}" />
                    @if ($mark['path'] !== null)
                        <path d="{{ $mark['path'] }}" pathLength="100" stroke="{{ $mark['color'] }}" class="jds-radial-chart__bar" />
                    @endif
                    <circle cx="{{ $mark['x'] }}" cy="{{ $mark['y'] }}" r="0.5" class="jds-polar-chart__anchor" data-chart-anchor="" />
                </g>
            @endforeach
        </svg>
        @include('jds::components.polar-chart.center')
        @include('jds::components.polar-chart.tooltip', ['hideTooltipLabel' => true])
    </div>
    {{ $slot }}
</div>
