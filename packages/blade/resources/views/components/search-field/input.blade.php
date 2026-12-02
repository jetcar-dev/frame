<input {{ $attributes->class('jds-search-field__input')->merge([
    'data-slot' => 'search-field-input', 'type' => 'search', 'autocomplete' => 'off',
    'aria-label' => $attributes->has('aria-labelledby') ? null : 'Search options',
]) }} />
