@props(['href' => null, 'variant' => 'default', 'isDisabled' => false, 'textValue' => null])
@php($tag = $href === null ? 'div' : 'a')
<{{ $tag }} {{ $attributes->class(['jds-menu-item', 'jds-menu-item--'.($variant === 'danger' ? 'danger' : 'default')])->merge([
    'data-slot' => 'menu-item',
    'data-text-value' => $textValue,
    'data-disabled' => $isDisabled ? 'true' : null,
    'aria-disabled' => $isDisabled ? 'true' : null,
    'href' => $href,
    'role' => 'menuitem',
    'tabindex' => '-1',
]) }}>{{ $slot }}</{{ $tag }}>
