@php
    $imageBase = 'https://heroui-assets.nyc3.cdn.digitaloceanspaces.com/avatars';
    $assignees = [
        ['John Doe', 'blue', 'JD'],
        ['Kate Wilson', 'green', 'KW'],
        ['Emily Chen', 'purple', 'EC'],
    ];
@endphp

<div class="assignees">
    <x-jds::avatar-group class="assignees__avatars" overlap="clip" size="sm"
        role="group" aria-label="Assignees">
        @foreach ($assignees as [$name, $image, $initials])
            <x-jds::avatar>
                <x-jds::avatar.image :src="$imageBase.'/'.$image.'.jpg'" :alt="$name" />
                <x-jds::avatar.fallback role="img" :aria-label="$name">{{ $initials }}</x-jds::avatar.fallback>
            </x-jds::avatar>
        @endforeach
        <x-jds::avatar>
            <x-jds::avatar.fallback>
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                    <path fill="currentColor" d="M8 8.5c3.85 0 7 2.5 7 4.5a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2c0-2 3.15-4.5 7-4.5M8 10c-1.61 0-3.064.526-4.092 1.234C2.798 12.001 2.5 12.733 2.5 13a.5.5 0 0 0 .5.5h10a.5.5 0 0 0 .5-.5c0-.267-.297-1-1.408-1.766C11.064 10.526 9.609 10 8 10m0-9a3.5 3.5 0 1 1 0 7 3.5 3.5 0 0 1 0-7m0 1.5a2 2 0 1 0 0 4 2 2 0 0 0 0-4" />
                </svg>
            </x-jds::avatar.fallback>
        </x-jds::avatar>
        <x-jds::avatar-group.count>+3</x-jds::avatar-group.count>
    </x-jds::avatar-group>
    <span>Assignees</span>
</div>

<style>
    .assignees {
        display: inline-flex;
        align-items: center;
        gap: 0.625rem;
        border: 1px solid color-mix(in oklab, var(--border) 70%, transparent);
        border-radius: 9999px;
        background-color: color-mix(in oklab, var(--surface) 95%, transparent);
        padding: 0.25rem 0.75rem 0.25rem 0.25rem;
        box-shadow: 0 1px 2px rgb(0 0 0 / 0.05), 0 0 0 1px rgb(0 0 0 / 0.04);
        color: var(--foreground);
        font-size: 0.875rem;
        font-weight: 500;
        line-height: 1.25rem;
    }
    .assignees__avatars { --avatar-group-overlap: 0.7rem; --avatar-group-seam: 2px; }
    :root[data-theme="dark"] .assignees {
        border-color: color-mix(in oklab, var(--border) 80%, transparent);
        background-color: color-mix(in oklab, var(--surface) 90%, transparent);
        box-shadow: 0 1px 2px rgb(0 0 0 / 0.05), 0 0 0 1px rgb(255 255 255 / 0.1);
    }
</style>
