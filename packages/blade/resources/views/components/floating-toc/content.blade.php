@props(['placement' => null, 'offset' => 8, 'crossOffset' => 0, 'containerPadding' => 12, 'shouldFlip' => true])
@php
    if ($placement !== null && ! preg_match('/^(?:(?:top|bottom)(?: (?:left|right|start|end))?|(?:left|right|start|end)(?: (?:top|bottom))?)$/D', $placement)) {
        throw new \InvalidArgumentException('Invalid Frame Floating TOC content placement.');
    }
@endphp
<nav {{ $attributes->class('jds-floating-toc__content')->merge([
    'data-slot' => 'floating-toc-content', 'id' => 'jds-floating-toc-'.\Illuminate\Support\Str::uuid(),
    'aria-label' => '목차', 'tabindex' => '-1', 'popover' => 'manual', 'inert' => true,
    'data-preferred-placement' => $placement, 'data-offset' => (int) $offset, 'data-cross-offset' => (int) $crossOffset,
    'data-container-padding' => max(0, (int) $containerPadding), 'data-should-flip' => $shouldFlip ? 'true' : 'false',
]) }}>{{ $slot }}</nav>
