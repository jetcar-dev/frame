@props(['color' => null])
@php
    $dotColor = is_string($color) && ! preg_match('/[;{}<>\\\\]/', $color) ? $color : null;
@endphp
<div {{ $attributes->class('jds-widget__legend-item')->merge(['data-slot' => 'widget-legend-item']) }}>
    <span class="jds-widget__legend-item-dot" data-slot="widget-legend-item-dot" aria-hidden="true" @if ($dotColor) style="--jds-widget-legend-color: {{ $dotColor }}" @endif></span>
    <span class="jds-widget__legend-item-label" data-slot="widget-legend-item-label">{{ $slot }}</span>
</div>
