@aware(['jdsCalendar' => null])
<button {{ $attributes->class('jds-calendar-year-picker__trigger')->merge([
    'type' => 'button', 'data-slot' => 'calendar-year-picker-trigger',
    'aria-label' => $jdsCalendar()->yearTriggerLabel(), 'aria-expanded' => 'false',
    'disabled' => $jdsCalendar()->isDisabled,
]) }}>{{ $slot }}</button>
