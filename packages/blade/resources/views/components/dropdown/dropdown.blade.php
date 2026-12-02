@props(['isOpen' => null, 'defaultOpen' => false, 'trigger' => 'press'])
<div {{ $attributes->class('jds-dropdown')->merge([
    'data-slot' => 'dropdown',
    'data-default-open' => ($isOpen ?? $defaultOpen) ? 'true' : null,
    'data-controlled' => $isOpen !== null ? 'true' : null,
    'data-trigger' => $trigger,
]) }}>{{ $slot }}</div>
