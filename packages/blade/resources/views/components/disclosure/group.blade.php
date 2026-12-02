<div {{ $attributes->class('jds-disclosure-group')->merge([
    'data-slot' => 'disclosure-group',
    'data-allows-multiple-expanded' => $allowsMultipleExpanded ? 'true' : null,
    'data-disabled' => $isDisabled ? 'true' : null,
    'data-controlled' => $expandedKeys !== null ? 'true' : null,
]) }}>{{ $slot }}</div>
