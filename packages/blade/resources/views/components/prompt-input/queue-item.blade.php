@props(['value' => null])
<li {{ $attributes->class('jds-prompt-input__queue-item')->merge([
    'data-slot' => 'prompt-input-queue-item',
    'data-queue-value' => $value,
]) }}>{{ $slot }}</li>
