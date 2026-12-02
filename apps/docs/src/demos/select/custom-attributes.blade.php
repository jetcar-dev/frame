<x-jds::select id="profile-state" data-custom="select" placeholder="Select one" style="width: min(100%, 16rem);">
    <x-jds::label>State</x-jds::label>
    <x-jds::select.trigger data-custom="select-trigger">
        <x-jds::select.value />
        <x-jds::select.indicator />
    </x-jds::select.trigger>
    <x-jds::select.popover data-custom="select-popover">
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
