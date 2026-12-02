@props(['placement' => 'bottom', 'offset' => 8, 'crossOffset' => 0])
@aware(['jdsSegmentedField' => null])
@php($pickerSlot = $jdsSegmentedField ? $jdsSegmentedField()->pickerSlot() : 'date-picker')
<div {{ $attributes->class('jds-'.$pickerSlot.'__popover')->merge([
    'data-slot' => $pickerSlot.'-popover',
    'data-placement' => $placement,
    'data-preferred-placement' => $placement,
    'data-offset' => $offset,
    'data-cross-offset' => $crossOffset,
    'role' => 'dialog',
    'tabindex' => '-1',
    'popover' => 'manual',
    'hidden' => true,
]) }}>{{ $slot }}</div>
