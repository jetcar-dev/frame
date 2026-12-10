@aware(['variant' => 'ring'])
@props(['variant' => $variant])
@php
    $variants = ['ring', 'classic', 'dots', 'pulse', 'scan', 'grid', 'shuffle', 'wave', 'sparkle', 'atom', 'morph', 'helix', 'twist', 'infinity'];
    $variant = in_array($variant, $variants, true) ? $variant : 'ring';
    $viewBox = ['ring' => '0 0 24 24', 'classic' => '-12 -12 24 24', 'dots' => '0 0 24 24', 'pulse' => '0 0 24 24', 'scan' => '0 0 24 24', 'grid' => '0 0 16 16', 'shuffle' => '0 0 24 24', 'wave' => '0 0 24 24', 'sparkle' => '0 0 21 21', 'atom' => '0 0 16 16', 'morph' => '0 0 16 16', 'helix' => '0 0 20 20', 'twist' => '0 0 20 20', 'infinity' => '7 0 42 28'][$variant];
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
