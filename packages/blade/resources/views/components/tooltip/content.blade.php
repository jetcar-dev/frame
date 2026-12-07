@props(['placement' => 'top', 'offset' => null, 'crossOffset' => 0, 'containerPadding' => 12, 'shouldFlip' => true, 'showArrow' => false, 'as' => 'div'])
@php
    $tag = in_array($as, ['div', 'span', 'p'], true) ? $as : 'div';
    if (! preg_match('/^(?:(?:top|bottom)(?: (?:left|right|start|end))?|(?:left|right|start|end)(?: (?:top|bottom))?)$/D', $placement)) {
        throw new \InvalidArgumentException('Invalid Frame tooltip placement.');
    }
@endphp
<{{ $tag }} {{ $attributes->class('jds-tooltip')->merge([
    'id' => 'jds-tooltip-'.\Illuminate\Support\Str::uuid(),
    'role' => 'tooltip', 'popover' => 'manual', 'data-slot' => 'tooltip',
    'data-preferred-placement' => $placement, 'data-offset' => $offset ?? ($showArrow ? 7 : 3),
    'data-cross-offset' => $crossOffset, 'data-container-padding' => $containerPadding,
    'data-should-flip' => $shouldFlip ? 'true' : 'false',
]) }}>{{ $slot }}</{{ $tag }}>
