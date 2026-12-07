@props(['variant' => 'default'])
<div {{ $attributes->class('jds-empty-state__media')->merge([
    'data-slot' => 'empty-state-media', 'data-variant' => $variant === 'icon' ? 'icon' : 'default',
]) }}>{{ $slot }}</div>
