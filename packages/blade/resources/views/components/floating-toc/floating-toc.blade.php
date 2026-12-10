@props([
    'placement' => 'right', 'triggerMode' => 'hover', 'openDelay' => 200, 'closeDelay' => 300,
    'isOpen' => null, 'defaultOpen' => false, 'scrollContainer' => null, 'reduceMotion' => false,
])
@php
    if (! in_array($placement, ['left', 'right'], true) || ! in_array($triggerMode, ['hover', 'press'], true)) {
        throw new \InvalidArgumentException('Invalid Frame Floating TOC placement or trigger mode.');
    }
@endphp
<div {{ $attributes->class('jds-floating-toc')->merge([
    'data-slot' => 'floating-toc', 'data-placement' => $placement, 'data-trigger-mode' => $triggerMode,
    'data-open-delay' => max(0, (int) $openDelay), 'data-close-delay' => max(0, (int) $closeDelay),
    'data-controlled' => $isOpen === null ? null : 'true', 'data-open' => ($isOpen ?? $defaultOpen) ? 'true' : null,
    'data-scroll-container' => $scrollContainer, 'data-reduce-motion' => $reduceMotion ? 'true' : null,
]) }}>{{ $slot }}</div>
