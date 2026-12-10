@props(['placement' => 'top', 'offset' => 8, 'crossOffset' => 0, 'containerPadding' => 12, 'shouldFlip' => true])
@php
    if (! preg_match('/^(?:(?:top|bottom)(?: (?:left|right|start|end))?|(?:left|right|start|end)(?: (?:top|bottom))?)$/D', $placement)) {
        throw new \InvalidArgumentException('Invalid Frame Hover Card placement.');
    }
@endphp
<span {{ $attributes->class('jds-hover-card__content')->merge([
    'data-slot' => 'hover-card-content', 'id' => 'jds-hover-card-'.\Illuminate\Support\Str::uuid(),
    'role' => 'dialog', 'tabindex' => '-1', 'popover' => 'manual', 'inert' => true,
    'data-preferred-placement' => $placement, 'data-offset' => (int) $offset, 'data-cross-offset' => (int) $crossOffset,
    'data-container-padding' => max(0, (int) $containerPadding), 'data-should-flip' => $shouldFlip ? 'true' : 'false',
]) }}>{{ $slot }}</span>
