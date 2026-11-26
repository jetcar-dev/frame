@aware(['jdsTextField' => null])
@php
    $textField = $jdsTextField?->__invoke();
    $control = $textField?->controlAttributes($attributes, textarea: true) ?? $attributes;
@endphp
{{-- The HTML parser skips the first line break inside a textarea. --}}
<textarea {{ $textareaAttributes($control, $textField?->variant) }}>
{{ $initialValue($control, $slot) }}</textarea>
