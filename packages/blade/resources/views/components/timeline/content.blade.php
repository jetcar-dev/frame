@props(['side' => null])
<div {{ $attributes->class('jds-timeline__content')->merge([
    'data-slot' => 'timeline-content', 'data-side' => in_array($side, ['start', 'end'], true) ? $side : null,
]) }}>{{ $slot }}</div>
