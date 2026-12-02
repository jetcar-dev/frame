<button {{ $attributes->class('jds-autocomplete__clear-button')->merge([
    'type' => 'button', 'data-slot' => 'autocomplete-clear-button', 'aria-label' => 'Clear selection',
    'aria-hidden' => 'true', 'tabindex' => '-1', 'data-empty' => 'true', 'disabled' => true,
]) }}>
    @if ($slot->isEmpty())
        <svg data-slot="autocomplete-clear-button-icon" aria-hidden="true" viewBox="0 0 16 16" fill="none"><path d="m4 4 8 8m0-8-8 8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" /></svg>
    @else
        {{ $slot }}
    @endif
</button>
