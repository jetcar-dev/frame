@props(['isDisabled' => false])
<button {{ $attributes->class('jds-dropdown__trigger')->merge([
    'type' => 'button',
    'data-slot' => 'dropdown-trigger',
    'aria-haspopup' => 'menu',
    'aria-expanded' => 'false',
    'disabled' => $isDisabled,
]) }}>{{ $slot }}</button>
