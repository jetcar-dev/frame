<button {{ $attributes->class('jds-search-field__clear-button')->merge([
    'data-slot' => 'search-field-clear-button', 'type' => 'button', 'aria-label' => 'Clear search',
    'tabindex' => '-1', 'aria-hidden' => 'true', 'disabled' => true,
]) }}>
    <svg width="12" height="12" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="m4 4 8 8m0-8-8 8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" /></svg>
</button>
