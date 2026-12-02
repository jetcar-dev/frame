<div {{ $attributes->except(array_keys($accessibleAttributes()->all()))->class('jds-tag-group')->merge([
    'data-slot' => 'tag-group',
    'data-selection-mode' => $selectionMode,
    'data-selected-keys' => json_encode($initialKeys(), JSON_THROW_ON_ERROR),
    'data-controlled' => $selectedKeys !== null ? 'true' : null,
    'data-disabled' => $isDisabled ? 'true' : null,
    'data-allows-removing' => $allowsRemoving ? 'true' : null,
    'data-disallow-empty-selection' => $disallowEmptySelection ? 'true' : null,
]) }}>{{ $slot }}</div>
