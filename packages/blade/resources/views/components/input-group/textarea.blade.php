@aware(['jdsTextField' => null])
@php
    $field = $jdsTextField?->__invoke();
    $control = $field?->controlAttributes($attributes, textarea: true) ?? $attributes;
    $textarea = new \Jetcar\Jds\Components\TextArea\TextArea;
@endphp
{{-- The HTML parser skips the first line break inside a textarea. --}}
<textarea {{ $textarea->textareaAttributes($control, grouped: true) }}>
{{ $textarea->initialValue($control, $slot) }}</textarea>
