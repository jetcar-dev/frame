@props(['mask' => null])
@aware(['jdsTextField' => null])
@php
    $field = $jdsTextField?->__invoke();
    $control = $field?->controlAttributes($attributes) ?? $attributes;
    $input = new \Jetcar\Jds\Components\Input\Input(mask: $mask);
@endphp
<input {{ $input->inputAttributes($control, grouped: true) }}>
