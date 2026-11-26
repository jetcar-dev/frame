@aware(['jdsTextField' => null])
@php($textField = $jdsTextField?->__invoke())
<input {{ $inputAttributes($textField?->controlAttributes($attributes) ?? $attributes, $textField?->variant) }}>
