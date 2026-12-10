@props(['orientation' => 'horizontal', 'isResponsive' => false])

@php
    if (! in_array($orientation, ['horizontal', 'vertical'], true)) {
        throw new \InvalidArgumentException('Invalid Frame KPI Group orientation.');
    }
@endphp

<div {{ $attributes->class(['jds-kpi-group', 'jds-kpi-group--'.$orientation, 'jds-kpi-group--responsive' => $isResponsive])->merge(['data-slot' => 'kpi-group', 'data-orientation' => $orientation]) }}>
    {{ $slot }}
</div>
