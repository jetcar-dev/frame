@aware(['variant' => 'ring'])
@props(['variant' => $variant])
@php
    $variants = ['ring', 'classic', 'dots', 'pulse', 'scan', 'grid', 'shuffle', 'wave', 'sparkle', 'atom', 'morph', 'helix', 'twist', 'infinity'];
    $variant = in_array($variant, $variants, true) ? $variant : 'ring';
    $viewBox = match ($variant) {
        'atom' => '0 0 16 16',
        'infinity' => '0 0 36 24',
        default => '0 0 24 24',
    };
@endphp
<svg {{ $attributes->class(['jds-loader__indicator', 'jds-loader__indicator--'.$variant])->merge([
    'data-slot' => 'loader-indicator', 'aria-hidden' => 'true', 'focusable' => 'false',
    'viewBox' => $viewBox, 'fill' => 'none',
]) }}>
    @if ($slot->hasActualContent())
        {{ $slot }}
    @else
        @include('jds::components.loader.drawing', ['drawing' => $variant])
    @endif
</svg>
