<span {{ $attributes->class('jds-date-range-picker__range-separator')->merge([
    'data-slot' => 'date-range-picker-range-separator',
    'aria-hidden' => 'true',
]) }}>{{ $slot->isEmpty() ? ' - ' : $slot }}</span>
