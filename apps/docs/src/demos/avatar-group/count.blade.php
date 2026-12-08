@php
    $imageBase = '/images/avatar';
    $users = [
        ['John Doe', 'portrait-1.webp', 'JD'],
        ['Kate Wilson', 'portrait-2.webp', 'KW'],
        ['Emily Chen', 'portrait-3.webp', 'EC'],
        ['Michael Brown', 'portrait-4.webp', 'MB'],
        ['Olivia Davis', 'portrait-5.webp', 'OD'],
    ];
@endphp

<x-jds::avatar-group size="sm">
    @foreach (array_slice($users, 0, 3) as [$name, $image, $initials])
        <x-jds::avatar>
            <x-jds::avatar.image :src="$imageBase.'/'.$image" :alt="$name" />
            <x-jds::avatar.fallback role="img" :aria-label="$name">{{ $initials }}</x-jds::avatar.fallback>
        </x-jds::avatar>
    @endforeach
    <x-jds::avatar-group.count>+9</x-jds::avatar-group.count>
</x-jds::avatar-group>
