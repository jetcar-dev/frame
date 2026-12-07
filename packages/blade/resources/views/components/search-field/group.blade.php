@aware(['jdsSearchField' => null, 'jdsSelect' => null])
<div {{ $attributes->class([
    'jds-search-field__group',
    'jds-search-field__group--full-width' => $jdsSearchField?->__invoke()->fullWidth,
])->merge([
    'data-slot' => 'search-field-group',
    'data-jds-field-state' => $jdsSearchField && !$jdsSelect ? 'invalid disabled' : null,
]) }}>{{ $slot }}</div>
