@props(['size' => 'md', 'variant' => 'primary'])
<x-jds::button :$size :$variant {{ $attributes->class('jds-toast__action')->merge(['data-slot' => 'toast-action-button']) }}>{{ $slot }}</x-jds::button>
