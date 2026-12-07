@props(['variant' => 'primary'])
@php
    if (! in_array($variant, ['primary', 'secondary'], true)) {
        throw new \InvalidArgumentException("Invalid Frame Table variant: {$variant}.");
    }
@endphp
<div {{ $attributes->class(['jds-table-root', 'jds-table-root--'.$variant])->merge(['data-slot' => 'table']) }}>{{ $slot }}</div>
