@aware(['jdsTextField' => null, 'jdsRadioGroup' => null, 'jdsRadio' => null])
@php
    $field = ($jdsRadio ?? $jdsRadioGroup ?? $jdsTextField)?->__invoke();
    $attributes = $field?->messageAttributes($attributes, hasContent: ! $slot->isEmpty()) ?? $attributes;
@endphp
<{{ $elementType }} {{ $attributes->class('jds-description')->merge(['data-slot' => 'description', 'slot' => 'description']) }}>{{ $slot }}</{{ $elementType }}>
