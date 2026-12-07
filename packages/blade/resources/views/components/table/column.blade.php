@aware(['jdsTable' => null])
@props(['columnKey' => null, 'allowsSorting' => false, 'isRowHeader' => false, 'width' => null, 'minWidth' => null, 'maxWidth' => null])
@php
    $table = $jdsTable?->__invoke();
    $key = $columnKey ?? $attributes->get('id');
    $table?->registerColumn($key, $isRowHeader, (int) $attributes->get('colspan', 1));
    $sorted = $allowsSorting && $key !== null && $table?->sortColumn === $key;
    $width = is_numeric($width) ? max(0, (float) $width).'px' : $width;
    $styles = [];
    if ($width !== null && preg_match('/^\d+(?:\.\d+)?(?:px|em|rem|%)$/D', $width)) {
        $styles[] = 'width: '.$width;
    }
    if (is_numeric($minWidth)) {
        $styles[] = 'min-width: '.max(0, (float) $minWidth).'px';
    }
    if (is_numeric($maxWidth)) {
        $styles[] = 'max-width: '.max(0, (float) $maxWidth).'px';
    }
    $column = ($styles === [] ? $attributes : $attributes->style($styles))->class('jds-table__column')->merge([
        'data-slot' => 'table-column',
        'role' => 'columnheader',
        'scope' => 'col',
        'tabindex' => -1,
        'data-column-key' => $key,
        'data-row-header' => $isRowHeader ? 'true' : null,
        'data-allows-sorting' => $allowsSorting ? 'true' : null,
        'aria-sort' => $sorted ? $table->sortDirection : null,
        'data-min-width' => is_numeric($minWidth) ? max(0, (float) $minWidth) : null,
        'data-max-width' => is_numeric($maxWidth) ? max(0, (float) $maxWidth) : null,
    ]);
@endphp
<th {{ $column }}>{{ $slot }}</th>
