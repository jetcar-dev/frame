@props(['placement' => null, 'offset' => null])
<div {{ $attributes->class('jds-dropdown__popover')->merge([
    'data-slot' => 'dropdown-popover',
    'data-preferred-placement' => $placement,
    'data-offset' => $offset,
    'popover' => 'manual',
    'hidden' => true,
    'inert' => true,
]) }}>{{ $slot }}</div>
