@aware(['jdsOverlay' => null])
@props(['radius' => null])
@php(\Jetcar\Jds\Support\VisualOptions::validate($radius))
{{ $jdsOverlay()->part('dialog', $attributes->class([\Jetcar\Jds\Support\VisualOptions::radiusClass($radius)]), $slot) }}
