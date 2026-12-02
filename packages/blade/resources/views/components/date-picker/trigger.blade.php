@aware(['jdsSegmentedField' => null])
@php
    $picker = $jdsSegmentedField ? $jdsSegmentedField() : null;
    $pickerSlot = $picker?->pickerSlot() ?? 'date-picker';
    $ownDisabled = $attributes->has('disabled') && $attributes->get('disabled') !== false
        || in_array($attributes->get('aria-disabled'), [true, 'true'], true);
    $disabled = $ownDisabled || ($picker?->triggerDisabled() ?? false);
    $calendarLabel = str_starts_with(strtolower($picker?->locale ?? app()->getLocale() ?? 'en-US'), 'ko') ? '달력' : 'Calendar';
@endphp
<button {{ $attributes->class('jds-'.$pickerSlot.'__trigger')->merge([
    'data-slot' => $pickerSlot.'-trigger',
    'type' => 'button',
    'aria-haspopup' => 'dialog',
    'aria-expanded' => 'false',
    'aria-label' => $attributes->has('aria-labelledby') ? null : $calendarLabel,
    'disabled' => $disabled,
    'data-disabled' => $disabled ? 'true' : null,
    'data-jds-trigger-disabled' => $ownDisabled ? 'true' : null,
]) }}>{{ $slot }}</button>
