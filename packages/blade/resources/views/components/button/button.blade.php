@aware(['jdsButtonGroup' => null, 'jdsDisclosure' => null, 'jdsDisclosureGroup' => null])
@php($disclosure = $attributes->get('slot') === 'trigger' ? $jdsDisclosure?->__invoke() : null)

<button {{ $buttonAttributes($attributes, $jdsButtonGroup?->__invoke(), $disclosure, $jdsDisclosureGroup?->__invoke()) }}>@if ($loadingText !== null)
    <span class="jds-button__content">{{ $slot }}</span>
    <span class="jds-button__loading-text">{{ $loadingText }}</span>
@else
    {{ $slot }}
@endif</button>
