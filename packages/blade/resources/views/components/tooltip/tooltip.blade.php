@props(['delay' => null, 'closeDelay' => null, 'trigger' => 'hover', 'isDisabled' => false, 'shouldSkipAnimation' => false, 'defaultOpen' => false, 'isOpen' => null])

<span {{ $attributes->class('jds-tooltip-root')->merge([
    'data-slot' => 'tooltip-root',
    'data-tooltip-trigger' => $trigger === 'focus' ? 'focus' : 'hover',
    'data-disabled' => $isDisabled ? 'true' : null,
    'data-delay' => $delay,
    'data-close-delay' => $closeDelay,
    'data-skip-animation' => $shouldSkipAnimation ? 'true' : null,
    'data-tooltip-controlled' => $isOpen !== null ? 'true' : null,
    'data-tooltip-open' => ($isOpen ?? $defaultOpen) ? 'true' : null,
]) }}>{{ $slot }}</span>
