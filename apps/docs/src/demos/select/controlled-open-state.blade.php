<div style="display: flex; flex-direction: column; gap: 1rem;">
    <x-jds::select id="open-select" placeholder="Select one" style="width: min(100%, 16rem);">
        <x-jds::label>State</x-jds::label>
        <x-jds::select.trigger>
            <x-jds::select.value />
            <x-jds::select.indicator />
        </x-jds::select.trigger>
        <x-jds::select.popover placement="top">
            <x-jds::list-box>
                <x-jds::list-box.item value="florida" text-value="Florida">
                    Florida
                    <x-jds::list-box.item-indicator />
                </x-jds::list-box.item>
                <x-jds::list-box.item value="delaware" text-value="Delaware">
                    Delaware
                    <x-jds::list-box.item-indicator />
                </x-jds::list-box.item>
                <x-jds::list-box.item value="california" text-value="California">
                    California
                    <x-jds::list-box.item-indicator />
                </x-jds::list-box.item>
                <x-jds::list-box.item value="texas" text-value="Texas">
                    Texas
                    <x-jds::list-box.item-indicator />
                </x-jds::list-box.item>
                <x-jds::list-box.item value="new-york" text-value="New York">
                    New York
                    <x-jds::list-box.item-indicator />
                </x-jds::list-box.item>
                <x-jds::list-box.item value="washington" text-value="Washington">
                    Washington
                    <x-jds::list-box.item-indicator />
                </x-jds::list-box.item>
            </x-jds::list-box>
        </x-jds::select.popover>
    </x-jds::select>
    <x-jds::button id="toggle-select" aria-controls="open-select" aria-expanded="false">Open Select</x-jds::button>
    <output id="open-select-result" style="color: var(--jds-muted); font-size: .875rem;">Select is closed</output>
</div>

<script>
    const select = document.getElementById('open-select');
    const result = document.getElementById('open-select-result');
    const toggle = document.getElementById('toggle-select');

    toggle.onclick = () => { select.isOpen = !select.isOpen; };
    select.addEventListener('openchange', () => {
        result.textContent = select.isOpen ? 'Select is open' : 'Select is closed';
        toggle.textContent = select.isOpen ? 'Close Select' : 'Open Select';
        toggle.setAttribute('aria-expanded', String(select.isOpen));
    });
</script>
