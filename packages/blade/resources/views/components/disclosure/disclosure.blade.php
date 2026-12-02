@aware(['jdsDisclosureGroup' => null])
@php($group = $jdsDisclosureGroup?->__invoke())
<div {{ $attributes->class('jds-disclosure')->merge([
    'id' => $id,
    'data-slot' => 'disclosure',
    'data-key' => $group !== null ? $key : null,
    'data-expanded' => $expanded($group) ? 'true' : null,
    'data-disabled' => ($isDisabled || $group?->isDisabled) ? 'true' : null,
    'data-controlled' => $group === null && $isExpanded !== null ? 'true' : null,
]) }}>{{ $itemContent($slot) }}</div>
