@aware(['jdsSelect' => null, 'jdsListBoxItem' => null, 'jdsSegmentedField' => null, 'jdsNumberField' => null, 'jdsTextField' => null, 'jdsRadioGroup' => null, 'jdsRadio' => null, 'jdsCheckboxGroup' => null, 'jdsCheckbox' => null, 'jdsProgressIndicator' => null])
@aware(['jdsSlider' => null])
@php
    if ($jdsSlider) {
        $elementType = 'span';
        $attributes = $jdsSlider()->labelAttributes($attributes);
    } elseif ($jdsSelect) {
        $elementType = $elementType === 'label' ? 'span' : $elementType;
        if (! $jdsListBoxItem) {
            $attributes = $jdsSelect()->labelAttributes($attributes);
        }
    } elseif ($jdsListBoxItem) {
        $elementType = $elementType === 'label' ? 'span' : $elementType;
    } elseif ($jdsSegmentedField) {
        $elementType = $elementType === 'label' ? 'span' : $elementType;
        $attributes = $jdsSegmentedField()->labelAttributes($attributes);
    } elseif ($elementType === 'label' && $jdsNumberField) {
        $attributes = $jdsNumberField()->labelAttributes($attributes);
    } elseif ($jdsCheckboxGroup) {
        $elementType = $elementType === 'label' ? 'span' : $elementType;
        $attributes = $jdsCheckbox ? $attributes : $jdsCheckboxGroup()->labelAttributes($attributes);
    } elseif ($jdsRadioGroup) {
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
