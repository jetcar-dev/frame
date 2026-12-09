@props(['open' => null, 'defaultOpen' => false, 'isDisabled' => false])
<div {{ $attributes->class('jds-context-menu')->merge([
    'data-slot' => 'context-menu',
    'data-default-open' => ($open ?? $defaultOpen) && ! $isDisabled ? 'true' : null,
    'data-controlled' => $open !== null ? 'true' : null,
    'data-disabled' => $isDisabled ? 'true' : null,
]) }}>{{ $slot }}</div>
