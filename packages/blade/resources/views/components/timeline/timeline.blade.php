@props(['axis' => 'start', 'placement' => 'end', 'size' => 'md', 'density' => 'comfortable', 'itemAlign' => 'start'])
@php
    $axis = $axis === 'center' ? 'center' : 'start';
    $placement = in_array($placement, ['start', 'end', 'alternate'], true) ? $placement : 'end';
    $size = in_array($size, ['sm', 'md', 'lg'], true) ? $size : 'md';
    $density = $density === 'compact' ? 'compact' : 'comfortable';
@endphp
<ol {{ $attributes->class(['jds-timeline', 'jds-timeline--axis-'.$axis, 'jds-timeline--'.$density, 'jds-timeline--'.$size])->merge([
    'role' => 'list', 'data-slot' => 'timeline', 'data-axis' => $axis, 'data-placement' => $placement,
]) }}>{{ $slot }}</ol>
