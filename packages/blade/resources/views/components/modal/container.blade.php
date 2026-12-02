@aware(['jdsOverlay' => null])
@props(['placement' => 'auto', 'size' => 'md', 'scroll' => 'inside'])
@php
    $kind = $jdsOverlay()->kind();
    $jdsOverlay()->configure($placement, $size, $scroll);
@endphp
<div {{ $attributes->class([
    "jds-{$kind}__container",
    'jds-modal__container--scroll-outside' => $kind === 'modal' && $scroll === 'outside',
    'jds-modal__container--full' => $kind === 'modal' && $size === 'full',
])->merge(['data-slot' => "{$kind}-container", 'data-overlay-positioner' => 'true', 'data-placement' => $placement]) }}>{{ $slot }}</div>
