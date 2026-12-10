@php
    $gradientId = 'jds-chart-gradient-' . \Illuminate\Support\Str::uuid();
    $emptyChart = $geometry['targets'] === [];
    $barOnly = $kind === 'bar-chart';
@endphp

<div {{ $attributes->class(['jds-chart', 'jds-cartesian-chart', 'jds-' . $kind])->merge([
    'role' => 'group',
    'aria-label' => $chartLabel,
    'style' => '--jds-cartesian-chart-width:' . $cssWidth . ';--jds-cartesian-chart-height:' . $plotHeight . 'px',
]) }} data-slot="{{ $kind }}" data-jds-chart @if($horizontal) data-orientation="horizontal" @endif @if($sparkline) data-sparkline @endif @if($animated) data-animated @endif>
    @if($emptyChart)
        <div class="jds-cartesian-chart__empty" data-slot="chart-empty">{{ $empty ?? '표시할 데이터가 없습니다.' }}</div>
    @else
        <div class="jds-chart__plot jds-cartesian-chart__plot" data-slot="chart-plot">
            <svg class="jds-cartesian-chart__svg" viewBox="0 0 {{ $geometry['width'] }} {{ $geometry['height'] }}" preserveAspectRatio="none" role="group">
                <defs>
                    @foreach($geometry['series'] as $seriesIndex => $item)
                        @if($item['type'] === 'area' && $item['gradient'])
                            <linearGradient id="{{ $gradientId }}-{{ $seriesIndex }}" x1="0%" x2="0%" y1="0%" y2="100%" style="color:{{ $item['color'] }}">
                                <stop offset="0%" stop-color="currentColor" stop-opacity=".2" />
                                <stop offset="100%" stop-color="currentColor" stop-opacity=".02" />
                            </linearGradient>
                        @endif
                    @endforeach
                </defs>

                <g aria-hidden="true" class="jds-cartesian-chart__grid">
                    @foreach($geometry['grid'] as [$x1, $y1, $x2, $y2])
                        <line x1="{{ $x1 }}" y1="{{ $y1 }}" x2="{{ $x2 }}" y2="{{ $y2 }}" />
                    @endforeach
                </g>

                <g aria-hidden="true" class="jds-cartesian-chart__reveal">
                    @foreach($geometry['series'] as $seriesIndex => $item)
                        @if($item['type'] === 'area')
                            @foreach($item['paths'] as $path)
                                @if($path['fill'] !== null)
                                    <path d="{{ $path['fill'] }}" fill="{{ $item['gradient'] ? 'url(#' . $gradientId . '-' . $seriesIndex . ')' : $item['color'] }}" @if(!$item['gradient']) fill-opacity=".2" @endif />
                                @endif
                            @endforeach
                        @endif
                    @endforeach
                </g>

                <g aria-hidden="true">
                    @foreach($geometry['series'] as $item)
                        @if($item['type'] === 'bar')
                            @foreach($item['bars'] as $bar)
                                @php
                                    [$x, $y, $width, $height] = $bar;
                                @endphp
                                @if($bar['path'] === null)
                                    <rect class="jds-cartesian-chart__bar" x="{{ $x }}" y="{{ $y }}" width="{{ $width }}" height="{{ $height }}" rx="{{ $item['radius'] }}" fill="{{ $item['color'] }}" @if($bar['negative']) data-negative @endif />
                                @else
                                    <path class="jds-cartesian-chart__bar" d="{{ $bar['path'] }}" fill="{{ $item['color'] }}" @if($bar['negative']) data-negative @endif />
                                @endif
                            @endforeach
                        @endif
                    @endforeach
                </g>

                <g aria-hidden="true" class="jds-cartesian-chart__reveal">
                    @foreach($geometry['series'] as $item)
                        @if($item['type'] !== 'bar')
                            @foreach($item['paths'] as $path)
                                <path @class(['jds-cartesian-chart__line', 'jds-cartesian-chart__line--dashed' => $item['dashed']]) d="{{ $path['stroke'] }}" stroke="{{ $item['color'] }}" />
                            @endforeach
                            @foreach($item['dotsAt'] as [$x, $y])
                                <circle class="jds-cartesian-chart__dot" cx="{{ $x }}" cy="{{ $y }}" r="3" fill="{{ $item['color'] }}" />
                            @endforeach
                        @endif
                    @endforeach
                </g>

                @foreach($geometry['targets'] as $target)
                    @php
                        [$x, $y, $width, $height] = $target['hit'];
                        [$x1, $y1, $x2, $y2] = $target['cursor'];
                    @endphp
                    <g class="jds-cartesian-chart__target" tabindex="-1" role="img" aria-label="{{ $target['summary'] }}" data-chart-index="{{ $target['index'] }}" data-chart-label="{{ $target['label'] }}" data-chart-values="{{ $target['values'] }}">
                        @if(!$showTooltip)
                            <title>{{ $target['summary'] }}</title>
                        @endif
                        <rect class="jds-cartesian-chart__hit" x="{{ $x }}" y="{{ $y }}" width="{{ $width }}" height="{{ $height }}" />
                        @if($target['anchor'] !== null)
                            <circle data-chart-anchor cx="{{ $target['anchor'][0] }}" cy="{{ $target['anchor'][1] }}" r="1" visibility="hidden" />
                        @endif
                        @unless($barOnly)
                            <line class="jds-cartesian-chart__cursor" x1="{{ $x1 }}" y1="{{ $y1 }}" x2="{{ $x2 }}" y2="{{ $y2 }}" />
                            @foreach($target['points'] as $point)
                                <circle class="jds-cartesian-chart__dot jds-cartesian-chart__dot--active" cx="{{ $point['x'] }}" cy="{{ $point['y'] }}" r="4" fill="{{ $point['color'] }}" />
                            @endforeach
                        @endunless
                    </g>
                @endforeach
            </svg>

            @foreach($geometry['labels'] as $tick)
                <span class="jds-cartesian-chart__label jds-cartesian-chart__label--{{ $tick['axis'] }}" data-edge="{{ $tick['edge'] }}" style="{{ $tick['style'] }}" aria-hidden="true">{{ $tick['text'] }}</span>
            @endforeach

            @if($showTooltip)
                @isset($tooltip)
                    {{ $tooltip }}
                @else
                    <x-jds::chart-tooltip />
                @endisset
            @endif
        </div>
    @endif

    {{ $slot }}
</div>
