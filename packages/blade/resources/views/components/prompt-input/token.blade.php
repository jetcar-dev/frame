@props(['value' => null])
<span {{ $attributes->class('jds-prompt-input__token')->merge([
    'contenteditable' => 'false',
    'data-slot' => 'prompt-input-token',
    'data-token-value' => $value === null ? null : json_encode($value, JSON_THROW_ON_ERROR),
]) }}>{{ $slot }}</span>