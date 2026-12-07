@aware(['jdsTable' => null])
@props(['rowKey' => null, 'parentKey' => null, 'level' => 1, 'hasChildren' => false, 'isDisabled' => false])
@php
    $table = $jdsTable?->__invoke();
    $key = $rowKey ?? $attributes->get('id');
    $disabled = $isDisabled || $attributes->get('aria-disabled') === 'true';
@endphp
<tr {{ $attributes->class('jds-table__row')->merge([
    'data-slot' => 'table-row',
    'role' => 'row',
    'tabindex' => -1,
    'data-row-key' => $key,
    'data-parent-key' => $parentKey,
    'data-has-children' => $hasChildren ? 'true' : null,
] + ($table?->rowAttributes($key, $parentKey, (int) $level, $hasChildren, $disabled) ?? [])) }}>{{ $slot }}</tr>
