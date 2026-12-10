@props([
    'data' => [], 'dataKey' => 'value', 'labelKey' => 'label', 'height' => 80, 'strokeWidth' => 2,
    'color' => 'currentColor', 'fillColor' => null, 'connectNulls' => false, 'showTooltip' => false,
    'placement' => 'bottom', 'label' => null, 'domain' => null,
])

@php
    $height = min(1000, max(12, (int) $height));
    $strokeWidth = is_numeric($strokeWidth) && is_finite((float) $strokeWidth) ? min(16, max(0, (float) $strokeWidth)) : 2;
    $width = \Jetcar\Jds\Components\Kpi\Sparkline::WIDTH;
    $chart = \Jetcar\Jds\Components\Kpi\Sparkline::geometry($data, $dataKey, $labelKey, $height, $connectNulls, is_array($domain) ? $domain : null);
    $hasSlot = $slot->hasActualContent();
    $isInteractive = ! $hasSlot && ($showTooltip || isset($tooltip)) && $chart['points'] !== [];
    $tooltipId = $isInteractive ? 'jds-kpi-tooltip-'.(string) \Illuminate\Support\Str::uuid() : null;
    $gradientId = 'jds-kpi-fill-'.(string) \Illuminate\Support\Str::uuid();
@endphp

<div {{ $attributes->class(['jds-kpi__chart', 'jds-kpi__chart--inline' => $placement === 'inline'])->merge([
    'data-slot' => 'kpi-chart',
    'data-jds-kpi-points' => $isInteractive ? json_encode($chart['points'], JSON_THROW_ON_ERROR) : null,
    'style' => "--jds-kpi-chart-height: {$height}px; --jds-kpi-line-color: {$color}; --jds-kpi-fill-color: ".($fillColor ?? $color).';',
    'tabindex' => $isInteractive ? '0' : null,
    'role' => $isInteractive ? 'group' : (! $hasSlot && ($label || $attributes->has('aria-label')) ? 'img' : null),
    'aria-label' => $label ?? ($isInteractive ? '지표 추이' : null),
    'aria-describedby' => $tooltipId,
]) }}>
    @if ($hasSlot)
        {{ $slot }}
    @elseif ($chart['points'] !== [])
        <svg class="jds-kpi__plot" data-slot="kpi-plot" viewBox="0 0 {{ $width }} {{ $height }}" preserveAspectRatio="none" aria-hidden="true">
            <defs>
                <linearGradient id="{{ $gradientId }}" x1="0" x2="0" y1="0" y2="1">
                    <stop class="jds-kpi__area-color" offset="0%" stop-opacity=".2" />
                    <stop class="jds-kpi__area-color" offset="100%" stop-opacity="0" />
                </linearGradient>
            </defs>
            @if ($chart['areas'] !== '')
                <path d="{{ $chart['areas'] }}" fill="url(#{{ $gradientId }})" />
            @endif
            <path class="jds-kpi__line" d="{{ $chart['lines'] }}" stroke-width="{{ $strokeWidth }}" fill="none" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke" />
            @if ($isInteractive)
                <line class="jds-kpi__guide" data-kpi-chart-guide x1="0" x2="0" y1="0" y2="{{ $height }}" vector-effect="non-scaling-stroke" visibility="hidden" />
            @endif
        </svg>
    @endif
    @if ($isInteractive)
        <svg class="jds-kpi__chart-marker" aria-hidden="true"><circle class="jds-kpi__dot" data-kpi-chart-dot r="4" visibility="hidden" /></svg>
        <div id="{{ $tooltipId }}" class="jds-kpi__chart-tooltip" data-slot="kpi-chart-tooltip" aria-live="polite" hidden>
            @isset ($tooltip)
                {{ $tooltip }}
            @else
                <x-jds::chart-tooltip>
                    <x-jds::chart-tooltip.header>—</x-jds::chart-tooltip.header>
                    <x-jds::chart-tooltip.item>
                        <x-jds::chart-tooltip.indicator color="var(--jds-kpi-line-color)" />
                        <x-jds::chart-tooltip.label>{{ $label ?? '값' }}</x-jds::chart-tooltip.label>
                        <x-jds::chart-tooltip.value>—</x-jds::chart-tooltip.value>
                    </x-jds::chart-tooltip.item>
                </x-jds::chart-tooltip>
            @endisset
        </div>
    @endif
</div>
