@props(['elementType' => 'h3'])
@php
    if (! in_array($elementType, ['h2', 'h3', 'h4', 'h5', 'h6', 'span'], true)) {
        throw new \InvalidArgumentException("Invalid Frame Kanban column title element: {$elementType}.");
    }
@endphp
<{{ $elementType }} {{ $attributes->class('jds-kanban__column-title')->merge(['data-slot' => 'kanban-column-title']) }}>{{ $slot }}</{{ $elementType }}>
