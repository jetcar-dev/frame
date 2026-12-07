@props(['size' => null, 'color' => null, 'variant' => null])

<x-jds::avatar :$size :$color :$variant {{ $attributes->class('jds-avatar-group__count')->merge([
    'data-slot' => 'avatar-group-count',
    'data-jds-avatar-group-count' => 'true',
]) }}>
    <x-jds::avatar.fallback>{{ $slot }}</x-jds::avatar.fallback>
</x-jds::avatar>
