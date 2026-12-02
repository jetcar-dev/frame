@php
    $isDialog = $name === 'dialog';
    $classes = ["jds-{$kind}__{$name}"];
    if ($kind === 'modal') {
        $classes[] = "jds-modal__{$name}--scroll-{$scroll}";
        if ($isDialog) $classes[] = "jds-modal__dialog--{$size}";
    } elseif ($kind === 'alert-dialog' && $isDialog) {
        $classes[] = "jds-alert-dialog__dialog--{$size}";
    } elseif ($kind === 'sheet' && $isDialog) {
        $classes[] = "jds-sheet__dialog--{$placement}";
    } elseif ($isDialog) {
        $classes[] = "jds-drawer__dialog--{$placement}";
    }
@endphp
@if ($kind === 'sheet' && $isDialog)
    @php($attributes = $attributes->except(['role', 'aria-label', 'aria-labelledby', 'aria-describedby']))
@endif
<div {{ $attributes->class($classes)->merge([
    'data-slot' => "{$kind}-{$name}",
    'data-placement' => $isDialog ? $placement : null,
    'data-overlay-panel' => $isDialog ? 'true' : null,
    'tabindex' => $isDialog ? -1 : null,
]) }}>{{ $content }}</div>
