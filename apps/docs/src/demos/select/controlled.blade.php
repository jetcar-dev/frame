<div style="display: flex; flex-direction: column; gap: .5rem;">
    <x-jds::select id="controlled-select" default-value="california" placeholder="Select a state" style="width: min(100%, 16rem);">
        <x-jds::label>State (controlled)</x-jds::label>
        <x-jds::select.trigger>
            <x-jds::select.value />
            <x-jds::select.indicator />
        </x-jds::select.trigger>
        <x-jds::select.popover>
            <x-jds::list-box>
                <x-jds::list-box.item value="california" text-value="California">
                    California
                    <x-jds::list-box.item-indicator />
                </x-jds::list-box.item>
                <x-jds::list-box.item value="texas" text-value="Texas">
                    Texas
                    <x-jds::list-box.item-indicator />
                </x-jds::list-box.item>
                <x-jds::list-box.item value="florida" text-value="Florida">
                    Florida
                    <x-jds::list-box.item-indicator />
                </x-jds::list-box.item>
                <x-jds::list-box.item value="new-york" text-value="New York">
                    New York
                    <x-jds::list-box.item-indicator />
                </x-jds::list-box.item>
                <x-jds::list-box.item value="illinois" text-value="Illinois">
                    Illinois
                    <x-jds::list-box.item-indicator />
                </x-jds::list-box.item>
                <x-jds::list-box.item value="pennsylvania" text-value="Pennsylvania">
                    Pennsylvania
                    <x-jds::list-box.item-indicator />
                </x-jds::list-box.item>
            </x-jds::list-box>
        </x-jds::select.popover>
    </x-jds::select>
    <output id="controlled-select-result" style="color: var(--jds-muted); font-size: .875rem;">Selected: California</output>
</div>

<script>
    const select = document.getElementById('controlled-select');
    const result = document.getElementById('controlled-select-result');

    select.onchange = () => {
        result.textContent = 'Selected: ' + (select.selectedOptions[0]?.text || 'None');
    };
</script>
