@props(['isOpen' => null, 'defaultOpen' => false, 'reduceMotion' => false])
<div {{ $attributes->merge([
    'data-slot' => 'popover-root',
    'data-popover-open' => ($isOpen ?? $defaultOpen) ? 'true' : null,
    'data-popover-controlled' => $isOpen !== null ? 'true' : null,
    'data-reduce-motion' => $reduceMotion ? 'true' : null,
]) }}>{{ $slot }}</div>
