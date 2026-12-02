<div style="display: grid; gap: 1rem; width: min(100%, 16rem);">
    <x-jds::select is-disabled default-value="california" placeholder="Select one" style="width: min(100%, 16rem);">
        <x-jds::label>State</x-jds::label>
        <x-jds::select.trigger>
            <x-jds::select.value />
            <x-jds::select.indicator />
        </x-jds::select.trigger>
        <x-jds::select.popover>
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
    <x-jds::select is-disabled selection-mode="multiple" :default-value="['argentina', 'japan', 'france']" placeholder="Select countries" style="width: min(100%, 16rem);">
        <x-jds::label>Countries to Visit</x-jds::label>
        <x-jds::select.trigger>
            <x-jds::select.value />
            <x-jds::select.indicator />
        </x-jds::select.trigger>
        <x-jds::select.popover>
            <x-jds::list-box>
                <x-jds::list-box.item value="argentina" text-value="Argentina">
                    Argentina
                    <x-jds::list-box.item-indicator />
                </x-jds::list-box.item>
                <x-jds::list-box.item value="venezuela" text-value="Venezuela">
                    Venezuela
                    <x-jds::list-box.item-indicator />
                </x-jds::list-box.item>
                <x-jds::list-box.item value="japan" text-value="Japan">
                    Japan
                    <x-jds::list-box.item-indicator />
                </x-jds::list-box.item>
                <x-jds::list-box.item value="france" text-value="France">
                    France
                    <x-jds::list-box.item-indicator />
                </x-jds::list-box.item>
                <x-jds::list-box.item value="italy" text-value="Italy">
                    Italy
                    <x-jds::list-box.item-indicator />
                </x-jds::list-box.item>
                <x-jds::list-box.item value="spain" text-value="Spain">
                    Spain
                    <x-jds::list-box.item-indicator />
                </x-jds::list-box.item>
            </x-jds::list-box>
        </x-jds::select.popover>
    </x-jds::select>
</div>
