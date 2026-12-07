<div {{ $attributes->class('jds-table__column-resizer')->merge([
    'data-slot' => 'table-column-resizer',
    'role' => 'slider',
    'tabindex' => 0,
    'aria-orientation' => 'horizontal',
    'aria-label' => 'Resize column',
    'aria-valuemin' => 48,
    'aria-valuemax' => 2000,
    'aria-valuenow' => 48,
]) }}>{{ $slot }}</div>
