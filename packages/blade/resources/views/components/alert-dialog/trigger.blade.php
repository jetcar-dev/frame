@aware(['jdsOverlay' => null])
@props(['for' => null, 'isDisabled' => false])
<button {{ $attributes->class('jds-alert-dialog__trigger')->merge([
    'type' => 'button',
    'data-slot' => 'alert-dialog-trigger',
    'aria-haspopup' => 'dialog',
    'aria-expanded' => 'false',
    'data-overlay-target' => $for ?: $jdsOverlay()?->overlayId(),
    'disabled' => $isDisabled,
]) }}>{{ $slot }}</button>
