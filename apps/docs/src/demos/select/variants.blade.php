<div style="display: flex; flex-direction: column; gap: 1rem;">
    <x-jds::select variant="primary" placeholder="Select one" style="width: min(100%, 16rem);">
        <x-jds::label>Primary variant</x-jds::label>
        <x-jds::select.trigger>
            <x-jds::select.value />
            <x-jds::select.indicator />
        </x-jds::select.trigger>
        <x-jds::select.popover>
            <x-jds::list-box>
                <x-jds::list-box.item value="option1" text-value="Option 1">
                    Option 1
                    <x-jds::list-box.item-indicator />
                </x-jds::list-box.item>
                <x-jds::list-box.item value="option2" text-value="Option 2">
                    Option 2
                    <x-jds::list-box.item-indicator />
                </x-jds::list-box.item>
            </x-jds::list-box>
        </x-jds::select.popover>
    </x-jds::select>
    <x-jds::select variant="secondary" placeholder="Select one" style="width: min(100%, 16rem);">
        <x-jds::label>Secondary variant</x-jds::label>
        <x-jds::select.trigger>
            <x-jds::select.value />
            <x-jds::select.indicator />
        </x-jds::select.trigger>
        <x-jds::select.popover>
            <x-jds::list-box>
                <x-jds::list-box.item value="option1" text-value="Option 1">
                    Option 1
                    <x-jds::list-box.item-indicator />
                </x-jds::list-box.item>
                <x-jds::list-box.item value="option2" text-value="Option 2">
                    Option 2
                    <x-jds::list-box.item-indicator />
                </x-jds::list-box.item>
            </x-jds::list-box>
        </x-jds::select.popover>
    </x-jds::select>
</div>
