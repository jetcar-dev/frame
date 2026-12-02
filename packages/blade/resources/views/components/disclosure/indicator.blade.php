@aware(['jdsDisclosure' => null, 'jdsDisclosureGroup' => null])
@php($indicator = $attributes->class('jds-disclosure__indicator')->merge([
    'data-slot' => 'disclosure-indicator',
    'data-expanded' => $jdsDisclosure()->expanded($jdsDisclosureGroup?->__invoke()) ? 'true' : null,
    'aria-hidden' => 'true',
]))
@if ($slot->isEmpty())
    <svg {{ $indicator->merge(['viewBox' => '0 0 16 16', 'width' => '16', 'height' => '16', 'fill' => 'none', 'role' => 'presentation']) }}>
        <path fill="currentColor" fill-rule="evenodd" clip-rule="evenodd" d="M2.97 5.47a.75.75 0 0 1 1.06 0L8 9.44l3.97-3.97a.75.75 0 1 1 1.06 1.06l-4.5 4.5a.75.75 0 0 1-1.06 0l-4.5-4.5a.75.75 0 0 1 0-1.06"/>
    </svg>
@else
    <span {{ $indicator }}>{{ $slot }}</span>
@endif
