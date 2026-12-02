@aware(['jdsOverlay' => null])
@props(['for' => null])
<button {{ $attributes->class('jds-modal__trigger')->merge([
    'type' => 'button', 'data-slot' => 'modal-trigger', 'aria-haspopup' => 'dialog', 'aria-expanded' => 'false',
    'data-overlay-target' => $for ?: $jdsOverlay()?->overlayId(),
]) }}>{{ $slot }}</button>
