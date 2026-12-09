<div style="display: grid; gap: 2rem; justify-items: start;">
    @foreach (['sm', 'md', 'lg'] as $size)
        <div style="display: grid; gap: .5rem; justify-items: start;">
            <span style="font-size: .875rem; line-height: 1.25rem; color: var(--jds-muted);">{{ $size }}</span>
            <x-jds::segment :aria-label="'Workspace '.$size" :size="$size" default-selected-key="dashboard">
                <x-jds::segment.item item-key="dashboard">Dashboard</x-jds::segment.item>
                <x-jds::segment.item item-key="analytics">Analytics</x-jds::segment.item>
                <x-jds::segment.item item-key="reports">Reports</x-jds::segment.item>
                <x-jds::segment.item item-key="settings">Settings</x-jds::segment.item>
            </x-jds::segment>
        </div>
    @endforeach
</div>
