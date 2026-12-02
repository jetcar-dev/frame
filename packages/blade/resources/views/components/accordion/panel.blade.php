@aware(['jdsAccordion' => null, 'jdsAccordionItem' => null])
<div {{ $jdsAccordionItem()->panelAttributes($attributes, $jdsAccordionItem()->expanded($jdsAccordion?->__invoke())) }}>{{ $slot }}</div>
