@props(['elementType' => 'span'])

@php
    if (! in_array($elementType, ['span', 'div'], true)) {
        throw new InvalidArgumentException("Invalid JED alert description element type: {$elementType}.");
    }
@endphp
<{{ $elementType }} {{ $attributes->class('jds-alert__description')->merge(['data-slot' => 'alert-description']) }}>{{ $slot }}</{{ $elementType }}>
