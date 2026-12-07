@aware(['jdsSearchField' => null, 'jdsSelect' => null])
@php
    if ($jdsSearchField && !$jdsSelect) {
        $attributes = $jdsSearchField()->searchInputAttributes($attributes);
    }
@endphp
<input {{ $attributes->class('jds-search-field__input')->merge([
    'data-slot' => 'search-field-input', 'type' => 'search', 'autocomplete' => 'off',
    'aria-label' => ($jdsSelect || !$jdsSearchField) && !$attributes->has('aria-labelledby') ? 'Search options' : null,
]) }} />
