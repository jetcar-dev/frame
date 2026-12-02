@aware(['jdsOverlay' => null])
@props(['variant' => 'opaque'])
@php
    $sheet = $jdsOverlay();
    if (! in_array($variant, ['opaque', 'blur', 'transparent'], true)) {
        throw new \InvalidArgumentException('Invalid Frame sheet backdrop variant.');
    }
    $dismissable = $sheet->isDismissable ? 'true' : 'false';
@endphp
<dialog {{ $attributes->class(['jds-overlay', 'jds-sheet__overlay'])->merge($sheet->shellAttributes()->all())->merge([
    'id' => $sheet->overlayId(),
    'aria-modal' => 'true',
    'data-slot' => 'sheet-overlay',
    'data-overlay-shell' => 'true',
    'data-dismissable' => $dismissable,
    'data-keyboard-dismiss-disabled' => $sheet->isDismissable ? 'false' : 'true',
    'data-sheet-placement' => $sheet->placement,
    'data-sheet-detents' => $sheet->snapPoints ? json_encode($sheet->snapPoints, JSON_THROW_ON_ERROR) : null,
]) }}>
    <div class="jds-sheet__backdrop jds-sheet__backdrop--{{ $variant }}" data-slot="sheet-backdrop" data-overlay-backdrop="true" data-stack-index="0">
        {{ $slot }}
    </div>
</dialog>
