<x-jds::select selection-mode="multiple" placeholder="Select countries" style="width: min(100%, 16rem);">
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
            <x-jds::list-box.item value="thailand" text-value="Thailand">
                Thailand
                <x-jds::list-box.item-indicator />
            </x-jds::list-box.item>
            <x-jds::list-box.item value="new-zealand" text-value="New Zealand">
                New Zealand
                <x-jds::list-box.item-indicator />
            </x-jds::list-box.item>
            <x-jds::list-box.item value="iceland" text-value="Iceland">
                Iceland
                <x-jds::list-box.item-indicator />
            </x-jds::list-box.item>
        </x-jds::list-box>
    </x-jds::select.popover>
</x-jds::select>
