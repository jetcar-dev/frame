@aware(['jdsTable' => null, 'jdsTableRow' => null])
@props(['isRowHeader' => null, 'sortValue' => null, 'isTreeColumn' => false])
@php
    $table = $jdsTable?->__invoke();
    $index = $jdsTableRow?->__invoke()->nextColumn((int) $attributes->get('colspan', 1));
    $column = $table?->columnAt($index);
    $isRowHeader ??= $column['rowHeader'] ?? false;
    $isTreeColumn = $isTreeColumn || ($table?->treeColumn !== null && $table->treeColumn === ($column['key'] ?? null));
    $tag = $isRowHeader ? 'th' : 'td';
@endphp
<{{ $tag }} {{ $attributes->class('jds-table__cell')->merge([
    'data-slot' => 'table-cell',
    'role' => $isRowHeader ? 'rowheader' : 'gridcell',
    'scope' => $isRowHeader ? 'row' : null,
    'tabindex' => -1,
    'data-sort-value' => $sortValue,
    'data-tree-column' => $isTreeColumn ? 'true' : null,
]) }}>{{ $slot }}</{{ $tag }}>
