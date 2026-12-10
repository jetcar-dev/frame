@props(['color' => null, 'variant' => null])
@php($variant = in_array($variant, ['dot', 'line', 'dashed', 'none'], true) ? $variant : null)
<span {{ $attributes->class('jds-chart-tooltip__indicator')->merge(['data-slot' => 'chart-tooltip-indicator', 'aria-hidden' => 'true', 'data-indicator' => $variant])->style($color ? '--jds-chart-indicator: '.$color : []) }}></span>
