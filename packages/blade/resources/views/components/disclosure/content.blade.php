@aware(['jdsDisclosure' => null, 'jdsDisclosureGroup' => null])
<div {{ $jdsDisclosure()->panelAttributes($attributes, $jdsDisclosure()->expanded($jdsDisclosureGroup?->__invoke())) }}>{{ $slot }}</div>
