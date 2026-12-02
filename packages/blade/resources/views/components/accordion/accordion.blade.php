<div {{ $attributes->class([
    'jds-accordion',
    'jds-accordion--surface' => $variant === 'surface',
])->merge([
    'data-slot' => 'accordion',
    'data-allows-multiple-expanded' => $allowsMultipleExpanded ? 'true' : null,
    'data-disabled' => $isDisabled ? 'true' : null,
    'data-controlled' => $expandedKeys !== null ? 'true' : null,
]) }}>{{ $slot }}</div>
