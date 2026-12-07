@php
    $imageBase = 'https://heroui-assets.nyc3.cdn.digitaloceanspaces.com/avatars';
    $users = [
        ['John', 'blue', 'JD'],
        ['AB', null, 'AB'],
        ['Emily', 'purple', 'EC'],
        ['SM', null, 'SM'],
    ];
@endphp

<div class="avatar-group-overlaps">
    @foreach (['clip', 'ring'] as $overlap)
        <div class="avatar-group-overlap">
            <p>{{ $overlap }}</p>
            <div class="avatar-group-stripes">
                <x-jds::avatar-group :$overlap size="lg">
                    @foreach ($users as [$name, $image, $initials])
                        <x-jds::avatar>
                            @if ($image)
                                <x-jds::avatar.image :src="$imageBase.'/'.$image.'.jpg'" :alt="$name" />
                            @endif
                            <x-jds::avatar.fallback role="img" :aria-label="$name">{{ $initials }}</x-jds::avatar.fallback>
                        </x-jds::avatar>
                    @endforeach
                    <x-jds::avatar-group.count>+2</x-jds::avatar-group.count>
                </x-jds::avatar-group>
            </div>
        </div>
    @endforeach
</div>

<style>
    .avatar-group-overlaps,
    .avatar-group-overlap { display: flex; flex-direction: column; align-items: flex-start; }
    .avatar-group-overlaps { gap: 1.5rem; }
    .avatar-group-overlap { gap: 0.5rem; }
    .avatar-group-overlap p { margin: 0; color: var(--muted); font-size: 0.875rem; line-height: 1.25rem; }
    .avatar-group-stripes {
        display: inline-flex;
        border-radius: 0.75rem;
        padding: 1.5rem;
        background-color: color-mix(in oklab, var(--danger) 6%, var(--surface));
        background-image: repeating-linear-gradient(-45deg,
            transparent 0 10px, color-mix(in oklab, var(--danger) 12%, transparent) 10px 11px,
            transparent 11px 21px, color-mix(in oklab, var(--danger) 28%, transparent) 21px 22px);
        background-size: 24px 24px;
        animation: avatar-group-stripes 2.8s linear infinite;
    }
    @keyframes avatar-group-stripes { to { background-position: 24px 24px; } }
    @media (prefers-reduced-motion: reduce) {
        .avatar-group-stripes { animation: none; }
    }
</style>
