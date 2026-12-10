@props([
    'label' => null, 'items' => [], 'indicator' => 'dot', 'active' => null,
    'hideLabel' => false, 'hideHeader' => false, 'hideIndicator' => false,
    'valuePrefix' => '', 'valueSuffix' => '', 'locale' => null,
    'maximumFractionDigits' => 2,
])
@php
    $auto = $slot->isEmpty() && $label === null && empty($items);
    $indicator = $hideIndicator ? 'none' : (in_array($indicator, ['dot', 'line', 'dashed', 'none'], true) ? $indicator : 'dot');
    $hideLabel = $hideLabel || $hideHeader;
@endphp
<div {{ $attributes->class('jds-chart-tooltip')->merge(['role' => 'tooltip', 'data-slot' => 'chart-tooltip']) }}
    data-chart-indicator="{{ $indicator }}"
    @if($hideLabel) data-chart-hide-label @endif
    @if($active === false) data-chart-tooltip-inactive @endif
    @if($auto)
        data-chart-tooltip-auto data-chart-value-prefix="{{ $valuePrefix }}" data-chart-value-suffix="{{ $valueSuffix }}"
        data-chart-fraction-digits="{{ min(20, max(0, (int) $maximumFractionDigits)) }}"
        @if($locale) lang="{{ $locale }}" @endif
    @endif
    @if($auto || $active === false) hidden @endif>
    @if(!$slot->isEmpty())
        {{ $slot }}
    @else
        @if(!$hideLabel && $label !== null)<x-jds::chart-tooltip.header>{{ $label }}</x-jds::chart-tooltip.header>@endif
        @foreach($items as $item)
            <x-jds::chart-tooltip.item>
                @if($indicator !== 'none')<x-jds::chart-tooltip.indicator :color="$item['color'] ?? null" :variant="$indicator" />@endif
                <x-jds::chart-tooltip.label>{{ $item['label'] ?? '' }}</x-jds::chart-tooltip.label>
                <x-jds::chart-tooltip.value>{{ $valuePrefix }}{{ $item['value'] ?? '—' }}{{ $valueSuffix }}</x-jds::chart-tooltip.value>
            </x-jds::chart-tooltip.item>
        @endforeach
    @endif
</div>
