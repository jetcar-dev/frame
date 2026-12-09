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

<div class="avatar-group-sizes">
    @foreach (['sm' => 'Small', 'md' => 'Medium (default)', 'lg' => 'Large'] as $size => $label)
        <div class="avatar-group-size">
            <p>{{ $label }}</p>
            <x-jds::avatar-group :$size>
                @foreach (array_slice($users, 0, 4) as [$name, $image, $initials])
                    <x-jds::avatar>
                        <x-jds::avatar.image :src="$imageBase.'/'.$image" :alt="$name" />
                        <x-jds::avatar.fallback role="img" :aria-label="$name">{{ $initials }}</x-jds::avatar.fallback>
                    </x-jds::avatar>
                @endforeach
            </x-jds::avatar-group>
        </div>
    @endforeach
</div>

<style>
    .avatar-group-sizes,
    .avatar-group-size { display: flex; flex-direction: column; align-items: center; }
    .avatar-group-sizes { gap: 1.5rem; }
    .avatar-group-size { gap: 0.5rem; }
    .avatar-group-size p { margin: 0; color: var(--jds-muted); font-size: 0.875rem; line-height: 1.25rem; }
</style>
