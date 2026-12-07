@props(['columns' => 1])
<tbody {{ $attributes->class('jds-table__body')->merge(['data-slot' => 'table-body', 'role' => 'rowgroup']) }}>
    {{ $slot }}
    @if (isset($empty))
        <tr {{ $empty->attributes->class('jds-table__empty')->merge(['data-slot' => 'table-empty', 'role' => 'row']) }}>
            <td colspan="{{ max(1, (int) $columns) }}" role="gridcell">{{ $empty }}</td>
        </tr>
    @endif
</tbody>
