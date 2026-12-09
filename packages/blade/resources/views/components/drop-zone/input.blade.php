@aware(['jdsDropZone' => null])
@props(['accept' => null, 'multiple' => null, 'disabled' => null, 'required' => null, 'name' => null])
@php
    $zone = $jdsDropZone?->__invoke();
    $zone?->registerInput();
@endphp
<input {{ $attributes->class('jds-drop-zone__input')->merge([
    'type' => 'file', 'data-slot' => 'drop-zone-input', 'tabindex' => '-1',
    'name' => $name ?? $zone?->name, 'accept' => $accept ?? $zone?->accept,
    'multiple' => $multiple ?? $zone?->multiple ?? false,
    'disabled' => $disabled ?? $zone?->disabled ?? false,
    'required' => $required ?? $zone?->required ?? false,
]) }}>
