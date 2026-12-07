@props(['variant' => 'ring', 'size' => 'md', 'color' => 'accent', 'label' => null])

@php
    $sizes = ['sm', 'md', 'lg'];
    $colors = ['accent', 'current', 'success', 'warning', 'danger'];
    $variants = ['ring', 'classic', 'dots', 'pulse', 'scan', 'grid', 'shuffle', 'wave', 'sparkle', 'atom', 'morph', 'helix', 'twist', 'infinity'];
    $size = in_array($size, $sizes, true) ? $size : 'md';
    $color = in_array($color, $colors, true) ? $color : 'accent';
    $variant = in_array($variant, $variants, true) ? $variant : 'ring';
    $composed = $slot->hasActualContent();
    $fallback = $attributes->get('aria-label', '로딩 중');
@endphp
<span {{ $attributes->class(['jds-loader', 'jds-loader--'.$color, 'jds-loader--'.$size => $size !== 'md'])->merge([
    'role' => 'status', 'data-slot' => 'loader', 'data-size' => $size, 'data-variant' => $variant,
]) }}>
    @if ($composed)
        {{ $slot }}
    @else
        <x-jds::loader.indicator :$variant />
        @if (filled($label))
            <x-jds::loader.label>{{ $label }}</x-jds::loader.label>
        @endif
    @endif
    <span data-slot="loader-fallback" class="jds-loader__fallback">{{ $fallback }}</span>
</span>
