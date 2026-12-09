<div style="display: grid; justify-items: center; gap: 1rem;">
    <x-jds::segment id="controlled-segment" aria-label="Workspace" selected-key="analytics">
        <x-jds::segment.item item-key="dashboard">Dashboard</x-jds::segment.item>
        <x-jds::segment.item item-key="analytics">Analytics</x-jds::segment.item>
        <x-jds::segment.item item-key="reports">Reports</x-jds::segment.item>
        <x-jds::segment.item item-key="settings">Settings</x-jds::segment.item>
    </x-jds::segment>
    <p id="segment-choice" role="status" style="margin: 0; font-size: .875rem; line-height: 1.25rem; color: var(--jds-muted);">Selected: analytics</p>
</div>

<script type="module">
    const segment = document.getElementById('controlled-segment');
    const output = document.getElementById('segment-choice');

    segment.onChange(value => {
        segment.value = value;
        output.textContent = 'Selected: ' + value;
    });
</script>
