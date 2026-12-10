@props(['variant' => 'primary', 'showColumnDividers' => false])
@php
    if (! in_array($variant, ['primary', 'secondary'], true)) {
        throw new \InvalidArgumentException("Invalid Frame Table variant: {$variant}.");
    }
@endphp
<div {{ $attributes->class(['jds-table-root', 'jds-table-root--'.$variant])->merge(['data-slot' => 'table', 'data-column-dividers' => $showColumnDividers ? 'true' : null]) }}>{{ $slot }}</div>
