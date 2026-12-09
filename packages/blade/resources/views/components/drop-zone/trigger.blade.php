@aware(['jdsDropZone' => null])
@props(['disabled' => false])
<button {{ $attributes->class('jds-button jds-button--outline jds-drop-zone__trigger')->merge(['data-slot' => 'drop-zone-trigger', 'type' => 'button', 'data-drop-zone-disabled' => $disabled ? 'true' : null, 'disabled' => $disabled || ($jdsDropZone?->__invoke()->disabled ?? false)]) }}>{{ $slot->isEmpty() ? 'Select files' : $slot }}</button>
