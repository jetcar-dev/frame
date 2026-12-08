@props(['force' => false])
<span {{ $attributes->class('jds-timeline__connector')->merge([
    'data-slot' => 'timeline-connector', 'aria-hidden' => 'true',
    'data-force' => $force === '' || filter_var($force, FILTER_VALIDATE_BOOLEAN) ? 'true' : null,
]) }}></span>
