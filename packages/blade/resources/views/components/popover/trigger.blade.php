@props(['isDisabled' => false])
<button {{ $attributes->class('jds-popover__trigger')->merge([
    'type' => 'button', 'data-slot' => 'popover-trigger', 'disabled' => $isDisabled,
]) }}>{{ $slot }}</button>
