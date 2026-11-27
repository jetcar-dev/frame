@aware(['jdsTextField' => null, 'jdsRadioGroup' => null, 'jdsRadio' => null, 'jdsProgressIndicator' => null])
@php
    if ($jdsRadioGroup) {
        $elementType = $elementType === 'label' ? 'span' : $elementType;
        $attributes = $jdsRadio ? $attributes : $jdsRadioGroup()->labelAttributes($attributes);
    } elseif ($elementType === 'label' && $jdsTextField) {
        $attributes = $jdsTextField()->labelAttributes($attributes);
    } elseif ($jdsProgressIndicator) {
        $elementType = 'span';
        $attributes = $jdsProgressIndicator()->labelAttributes($attributes);
    }
@endphp
<{{ $elementType }} {{ $attributes->class([
    'jds-label',
    'jds-label--required' => $isRequired,
    'jds-label--disabled' => $isDisabled,
    'jds-label--invalid' => $isInvalid,
])->merge(['data-slot' => 'label']) }}>{{ $slot }}</{{ $elementType }}>
