<span {{ $attributes->class('jds-select__clear-button')->merge(['data-slot' => 'select-clear-button', 'aria-hidden' => 'true', 'data-empty' => 'true']) }}>
    @if ($slot->isEmpty())
        <svg data-slot="select-clear-button-icon" width="14" height="14" viewBox="0 0 16 16" fill="none"><path d="m4 4 8 8m0-8-8 8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" /></svg>
    @else
        {{ $slot }}
    @endif
</span>
