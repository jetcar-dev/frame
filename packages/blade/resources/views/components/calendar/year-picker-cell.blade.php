<button {{ $attributes->class('jds-calendar-year-picker__year-cell')->merge(['type' => 'button', 'tabindex' => '-1', 'role' => 'option', 'data-slot' => 'calendar-year-picker-year-cell']) }}>
    <span data-jds-calendar-text></span>{{ $slot }}
</button>
