<span {{ $attributes->class('jds-calendar-year-picker__trigger-indicator')->merge(['data-slot' => 'calendar-year-picker-trigger-indicator', 'aria-hidden' => 'true']) }}>
    @if ($slot->isEmpty())
        <svg aria-hidden="true" width="1em" height="1em" viewBox="0 0 16 16" fill="none"><path d="m6 3.5 4.5 4.5L6 12.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
    @else
        {{ $slot }}
    @endif
</span>
