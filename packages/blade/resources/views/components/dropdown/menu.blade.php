@props(['selectionMode' => 'none', 'selectedKeys' => null, 'defaultSelectedKeys' => [], 'disabledKeys' => [], 'disallowEmptySelection' => false, 'shouldCloseOnSelect' => null])
<div {{ $attributes->class('jds-dropdown__menu')->merge([
    'role' => 'menu',
    'tabindex' => '-1',
    'data-slot' => 'dropdown-menu',
    'data-selection-mode' => $selectionMode,
    'data-selected-keys' => json_encode($selectedKeys ?? $defaultSelectedKeys, JSON_THROW_ON_ERROR),
    'data-disabled-keys' => json_encode($disabledKeys, JSON_THROW_ON_ERROR),
    'data-controlled' => $selectedKeys !== null ? 'true' : null,
    'data-disallow-empty-selection' => $disallowEmptySelection ? 'true' : null,
    'data-close-on-select' => $shouldCloseOnSelect !== null ? ($shouldCloseOnSelect ? 'true' : 'false') : null,
]) }}>{{ $slot }}</div>
