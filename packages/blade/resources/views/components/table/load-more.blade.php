@props(['columns' => 1])
<tr {{ $attributes->class('jds-table__load-more')->merge(['data-slot' => 'table-load-more', 'role' => 'row']) }}>
    <td role="rowheader" colspan="{{ max(1, (int) $columns) }}">{{ $slot }}</td>
</tr>
