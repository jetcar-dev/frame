@aware(['jdsToolbar' => null])
@php($orientation = $orientation ?? $jdsToolbar?->__invoke()->orientation ?? 'horizontal')
<div {{ $attributes->class([
    'jds-button-group',
    "jds-button-group--{$orientation}",
    'jds-button-group--full-width' => $fullWidth,
])->merge([
    'role' => 'group',
    'data-slot' => 'button-group',
    'data-disabled' => $isDisabled ? 'true' : null,
]) }}>{{ $groupContent($slot) }}</div>
