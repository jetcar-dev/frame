@aware(['jdsOverlay' => null])
@props(['for' => null])
<button {{ $attributes->class('jds-drawer__trigger')->merge([
    'type' => 'button', 'data-slot' => 'drawer-trigger', 'aria-haspopup' => 'dialog', 'aria-expanded' => 'false',
    'data-overlay-target' => $for ?: $jdsOverlay()?->overlayId(),
]) }}>{{ $slot }}</button>
