@props(['trend' => 'up', 'size' => 'sm', 'variant' => 'soft', 'radius' => null, 'tabularNums' => false])

@php
    $colors = ['up' => 'success', 'down' => 'danger', 'neutral' => 'default'];
    if (! isset($colors[$trend]) || ! in_array($variant, ['primary', 'secondary', 'soft', 'tertiary'], true)) {
        throw new \InvalidArgumentException('Invalid Frame trend chip direction or variant.');
    }
@endphp

<x-jds::chip :color="$colors[$trend]" :size="$size" :variant="$variant" :radius="$radius"
    :attributes="$attributes->class(['jds-trend-chip', 'jds-trend-chip--'.$size, 'jds-trend-chip--tabular' => $tabularNums])->merge(['data-slot' => 'trend-chip', 'data-trend' => $trend])">
    @if (isset($indicator) && $indicator->hasActualContent())
        <x-jds::trend-chip.indicator :attributes="$indicator->attributes">{{ $indicator }}</x-jds::trend-chip.indicator>
    @elseif ($trend !== 'neutral' && ! isset($indicator))
        <svg class="jds-trend-chip__indicator" data-slot="trend-chip-indicator" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            @if ($trend === 'up')
                <path d="M12 19V5m-5 5 5-5 5 5" />
            @else
                <path d="M12 5v14m5-5-5 5-5-5" />
            @endif
        </svg>
    @endif
    <span class="jds-trend-chip__label">
        @if (isset($prefix) && $prefix->hasActualContent())
            <x-jds::trend-chip.prefix :attributes="$prefix->attributes">{{ $prefix }}</x-jds::trend-chip.prefix>
        @endif
        <span class="jds-trend-chip__value" data-slot="trend-chip-value">{{ $slot }}</span>
        @if (isset($suffix) && $suffix->hasActualContent())
            <x-jds::trend-chip.suffix :attributes="$suffix->attributes">{{ $suffix }}</x-jds::trend-chip.suffix>
        @endif
    </span>
</x-jds::chip>
