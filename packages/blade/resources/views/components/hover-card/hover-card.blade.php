@props(['openDelay' => 700, 'closeDelay' => 300, 'isDisabled' => false, 'isOpen' => null, 'defaultOpen' => false, 'reduceMotion' => false])

<span {{ $attributes->class('jds-hover-card')->merge([
    'data-slot' => 'hover-card', 'data-open-delay' => max(0, (int) $openDelay), 'data-close-delay' => max(0, (int) $closeDelay),
    'data-disabled' => $isDisabled ? 'true' : null, 'data-controlled' => $isOpen === null ? null : 'true',
    'data-open' => ($isOpen ?? $defaultOpen) ? 'true' : null, 'data-reduce-motion' => $reduceMotion ? 'true' : null,
]) }}>{{ $slot }}</span>
