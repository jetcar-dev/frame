@props(['status' => null])
@php
    $override = $status;
@endphp
@aware(['size' => 'md', 'status' => 'default'])
@php
    $size = in_array($size, ['sm', 'md', 'lg'], true) ? $size : 'md';
    $tone = $override ?? $status;
    $tone = in_array($tone, ['default', 'current', 'success', 'warning', 'danger', 'muted'], true) ? $tone : 'default';
@endphp
<span {{ $attributes->class(['jds-timeline__marker', 'jds-timeline__marker--'.$size])->merge([
    'data-slot' => 'timeline-marker', 'data-status' => $tone, 'aria-hidden' => 'true',
]) }}>{{ $slot }}</span>
