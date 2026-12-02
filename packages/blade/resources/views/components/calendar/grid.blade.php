@aware(['jdsCalendar' => null])
@props(['offset' => 0])
@php($block = $jdsCalendar()->block())
<table {{ $attributes->class('jds-'.$block.'__grid')->merge([
    'data-slot' => $block.'-grid', 'data-offset' => $offset, 'role' => 'grid',
    'aria-label' => $jdsCalendar()->gridLabel((int) $offset),
    'aria-multiselectable' => $jdsCalendar()->isRange() || $jdsCalendar()->selectionMode === 'multiple' ? 'true' : null,
    'aria-readonly' => $jdsCalendar()->isReadOnly ? 'true' : null,
    'cellpadding' => '0',
]) }}>{{ $slot }}</table>
