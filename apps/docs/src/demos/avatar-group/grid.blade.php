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

<x-jds::avatar-group is-grid :max="5">
    @foreach ($users as [$name, $image, $initials])
        <x-jds::avatar>
            <x-jds::avatar.image :src="$imageBase.'/'.$image.'.jpg'" :alt="$name" />
            <x-jds::avatar.fallback role="img" :aria-label="$name">{{ $initials }}</x-jds::avatar.fallback>
        </x-jds::avatar>
    @endforeach
</x-jds::avatar-group>
