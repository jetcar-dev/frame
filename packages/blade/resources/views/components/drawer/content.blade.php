@aware(['jdsOverlay' => null])
@props(['placement' => 'bottom'])
@php($jdsOverlay()->configure($placement))
<div {{ $attributes->class(['jds-drawer__content', "jds-drawer__content--{$placement}"])->merge([
    'data-slot' => 'drawer-content', 'data-overlay-positioner' => 'true', 'data-placement' => $placement,
]) }}>{{ $slot }}</div>
