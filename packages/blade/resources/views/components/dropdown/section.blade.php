@props(['selectionMode' => null, 'selectedKeys' => null, 'defaultSelectedKeys' => [], 'disabledKeys' => [], 'disallowEmptySelection' => false])
<div {{ $attributes->class('jds-menu-section')->merge([
    'role' => 'group',
    'data-slot' => 'menu-section',
    'data-selection-mode' => $selectionMode,
    'data-selected-keys' => json_encode($selectedKeys ?? $defaultSelectedKeys, JSON_THROW_ON_ERROR),
    'data-disabled-keys' => json_encode($disabledKeys, JSON_THROW_ON_ERROR),
    'data-controlled' => $selectedKeys !== null ? 'true' : null,
    'data-disallow-empty-selection' => $disallowEmptySelection ? 'true' : null,
]) }}>{{ $slot }}</div>
