@aware(['jdsCalendar' => null])
@props(['offset' => 0, 'format' => null])
<span {{ $attributes->class('jds-calendar-year-picker__trigger-heading')->merge([
    'data-slot' => 'calendar-year-picker-trigger-heading',
    'data-offset' => $offset,
    'data-format' => $format === null ? null : json_encode($format),
    'data-jds-custom-heading' => $slot->isNotEmpty(),
]) }}>{{ $slot->isEmpty() ? $jdsCalendar()->heading((int) $offset, $format) : $slot }}</span>
