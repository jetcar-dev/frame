@aware(['jdsCalendar' => null])
@props(['format' => null])
<div {{ $attributes->class('jds-calendar-year-picker__year-grid')->merge([
    'role' => 'listbox', 'tabindex' => '-1', 'aria-hidden' => 'true', 'aria-label' => $jdsCalendar()->yearLabel(),
    'data-slot' => 'calendar-year-picker-grid', 'data-format' => $format === null ? null : json_encode($format), 'inert' => true,
]) }}>{{ $slot }}</div>
