@aware(['jdsAccordion' => null])
@php($accordion = $jdsAccordion?->__invoke())
<div {{ $attributes->class('jds-accordion__item')->merge([
    'id' => $id,
    'data-slot' => 'accordion-item',
    'data-key' => $key,
    'data-expanded' => $expanded($accordion) ? 'true' : null,
    'data-disabled' => $isDisabled || $accordion?->isDisabled ? 'true' : null,
    'data-hide-separator' => $accordion?->hideSeparator ? 'true' : null,
    'data-controlled' => $isExpanded !== null ? 'true' : null,
]) }}>{{ $itemContent($slot) }}</div>
