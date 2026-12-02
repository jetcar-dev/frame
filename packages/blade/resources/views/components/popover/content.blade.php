@props(['placement' => 'bottom', 'offset' => 8, 'crossOffset' => 0, 'containerPadding' => 12, 'shouldFlip' => true, 'isNonModal' => false])
@php
    if (! preg_match('/^(?:(?:top|bottom)(?: (?:left|right|start|end))?|(?:left|right|start|end)(?: (?:top|bottom))?)$/D', $placement)) {
        throw new \InvalidArgumentException('Invalid Frame popover placement.');
    }
@endphp
<div {{ $attributes->class('jds-popover')->merge([
    'id' => 'jds-popover-'.\Illuminate\Support\Str::uuid(),
    'popover' => 'manual',
    'data-slot' => 'popover-content',
    'data-preferred-placement' => $placement,
    'data-offset' => $offset,
    'data-cross-offset' => $crossOffset,
    'data-container-padding' => $containerPadding,
    'data-should-flip' => $shouldFlip ? 'true' : 'false',
    'data-non-modal' => $isNonModal ? 'true' : null,
]) }}>{{ $slot }}</div>
