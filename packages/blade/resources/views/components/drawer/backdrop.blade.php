@aware(['jdsOverlay' => null])
@props(['variant' => 'opaque', 'isDismissable' => true, 'isKeyboardDismissDisabled' => false])
@php
    if (! in_array($variant, ['transparent', 'opaque', 'blur'], true)) {
        throw new \InvalidArgumentException('Invalid Frame overlay backdrop variant.');
    }
@endphp
<dialog class="jds-overlay" id="{{ $jdsOverlay()->overlayId() }}" aria-modal="true" {{ $jdsOverlay()->shellAttributes() }}
    data-overlay-shell data-dismissable="{{ $isDismissable ? 'true' : 'false' }}"
    data-keyboard-dismiss-disabled="{{ $isKeyboardDismissDisabled ? 'true' : 'false' }}">
    <div {{ $attributes->class(["jds-drawer__backdrop", "jds-drawer__backdrop--{$variant}"])->merge([
        'data-slot' => 'drawer-backdrop', 'data-overlay-backdrop' => 'true',
    ]) }}>{{ $slot }}</div>
</dialog>
