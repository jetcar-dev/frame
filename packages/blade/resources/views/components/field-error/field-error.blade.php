@aware(['jdsTextField' => null, 'jdsRadioGroup' => null, 'jdsRadio' => null])
@php
    $field = ($jdsRadio ?? $jdsRadioGroup ?? $jdsTextField)?->__invoke();
    $errors = $field->validationErrors ?? [];
    $nativeMessage = $field && !$jdsRadio && $slot->isEmpty() && $errors === [];
    $attributes = $field?->messageAttributes($attributes, error: true, hasContent: ! $nativeMessage) ?? $attributes;
@endphp
<{{ $elementType }} {{ $attributes->class('jds-field-error')->merge([
    'data-slot' => 'field-error',
    'slot' => 'errorMessage',
    'data-visible' => '',
    'data-jds-validation-message' => $nativeMessage ? '' : null,
]) }}>{{ $field && $slot->isEmpty() ? implode(' ', $errors) : $slot }}</{{ $elementType }}>
