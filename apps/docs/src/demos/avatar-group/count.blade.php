@php
    $imageBase = 'https://heroui-assets.nyc3.cdn.digitaloceanspaces.com/avatars';
    $users = [
        ['John Doe', 'blue', 'JD'],
        ['Kate Wilson', 'green', 'KW'],
        ['Emily Chen', 'purple', 'EC'],
        ['Michael Brown', 'orange', 'MB'],
        ['Olivia Davis', 'red', 'OD'],
    ];
@endphp

<x-jds::avatar-group size="sm">
    @foreach (array_slice($users, 0, 3) as [$name, $image, $initials])
        <x-jds::avatar>
            <x-jds::avatar.image :src="$imageBase.'/'.$image.'.jpg'" :alt="$name" />
            <x-jds::avatar.fallback role="img" :aria-label="$name">{{ $initials }}</x-jds::avatar.fallback>
        </x-jds::avatar>
    @endforeach
    <x-jds::avatar-group.count>+9</x-jds::avatar-group.count>
</x-jds::avatar-group>
