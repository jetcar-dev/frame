@aware(['jdsSelect' => null, 'jdsListBoxItem' => null, 'jdsSegmentedField' => null, 'jdsNumberField' => null, 'jdsTextField' => null, 'jdsRadioGroup' => null, 'jdsRadio' => null, 'jdsCheckboxGroup' => null, 'jdsCheckbox' => null])
@php
    $field = ($jdsSelect ? ($jdsListBoxItem ? null : $jdsSelect) : ($jdsSegmentedField ?? $jdsNumberField ?? ($jdsCheckboxGroup ? ($jdsCheckbox ? null : $jdsCheckboxGroup) : ($jdsRadio ?? $jdsRadioGroup ?? $jdsTextField))))?->__invoke();
    $attributes = $field?->messageAttributes($attributes, hasContent: ! $slot->isEmpty()) ?? $attributes;
@endphp
<{{ $elementType }} {{ $attributes->class('jds-description')->merge(['data-slot' => 'description', 'slot' => 'description']) }}>{{ $slot }}</{{ $elementType }}>
