@aware(['jdsSelect' => null])
@props(['fullWidth' => false])
<div {{ $attributes->class([
    'jds-combo-box__input-group',
    'jds-combo-box__input-group--full-width' => $fullWidth || $jdsSelect?->__invoke()?->fullWidth,
])->merge(['data-slot' => 'combo-box-input-group']) }}>{{ $slot }}</div>
