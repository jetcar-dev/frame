@aware(['jdsDisclosure' => null, 'jdsDisclosureGroup' => null])
@props(['isDisabled' => false])
@php($group = $jdsDisclosureGroup?->__invoke())
<button {{ $jdsDisclosure()->triggerAttributes($attributes, $jdsDisclosure()->expanded($group), $isDisabled || ($group?->isDisabled ?? false)) }}>{{ $slot }}</button>
