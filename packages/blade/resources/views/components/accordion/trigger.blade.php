@aware(['jdsAccordion' => null, 'jdsAccordionItem' => null])
@props(['isDisabled' => false])
@php($accordion = $jdsAccordion?->__invoke())
<button {{ $jdsAccordionItem()->triggerAttributes($attributes, $jdsAccordionItem()->expanded($accordion), $isDisabled || ($accordion?->isDisabled ?? false)) }}>{{ $slot }}</button>
