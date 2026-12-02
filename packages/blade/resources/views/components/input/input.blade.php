@aware(['jdsTextField' => null, 'jdsSelect' => null])
@php
    $picker = $jdsSelect?->__invoke();
    $textField = $picker instanceof \Jetcar\Jds\Components\ComboBox\ComboBox ? $picker : $jdsTextField?->__invoke();
@endphp
<input {{ $inputAttributes($textField?->controlAttributes($attributes) ?? $attributes, $textField?->variant) }}>
