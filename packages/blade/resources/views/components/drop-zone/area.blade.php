@aware(['jdsDropZone' => null])
@props(['isDisabled' => false, 'disabled' => false])
@php
    $zone = $jdsDropZone?->__invoke();
    $localDisabled = $disabled || $isDisabled;
    $disabled = $localDisabled || ($zone?->disabled ?? false);
@endphp
<div {{ $attributes->class('jds-drop-zone__area')->merge(['data-slot' => 'drop-zone-area', 'data-disabled' => $disabled ? 'true' : null, 'data-drop-zone-disabled' => $localDisabled ? 'true' : null]) }}>
    <button type="button" class="jds-drop-zone__sr-only" data-drop-zone-focus aria-label="파일 업로드" @disabled($disabled)></button>
    {{ $slot }}
</div>
