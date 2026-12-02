@aware(['jdsOverlay' => null])
@props(['variant' => 'opaque', 'isDismissable' => null, 'isKeyboardDismissDisabled' => null])
@php
    $kind = $jdsOverlay()->kind();
    $isAlertDialog = $kind === 'alert-dialog';
    $isDismissable ??= ! $isAlertDialog;
    $isKeyboardDismissDisabled ??= $isAlertDialog;
    if (! in_array($variant, ['transparent', 'opaque', 'blur'], true)) {
        throw new \InvalidArgumentException('Invalid Frame overlay backdrop variant.');
    }
@endphp
<dialog class="jds-overlay" id="{{ $jdsOverlay()->overlayId() }}" aria-modal="true" {{ $jdsOverlay()->shellAttributes() }} @if ($isAlertDialog) role="alertdialog" @endif
    data-overlay-shell data-dismissable="{{ $isDismissable ? 'true' : 'false' }}"
    data-keyboard-dismiss-disabled="{{ $isKeyboardDismissDisabled ? 'true' : 'false' }}">
    <div {{ $attributes->class(["jds-{$kind}__backdrop", "jds-{$kind}__backdrop--{$variant}"])->merge([
        'data-slot' => "{$kind}-backdrop", 'data-overlay-backdrop' => 'true',
    ]) }}>{{ $slot }}</div>
</dialog>
