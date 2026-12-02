<div style="display: flex; flex-direction: column; gap: 1rem; width: min(100%, 25rem);">
    <x-jds::select full-width placeholder="Select one">
        <x-jds::label>Favorite Animal</x-jds::label>
        <x-jds::select.trigger>
            <x-jds::select.value />
            <x-jds::select.indicator />
        </x-jds::select.trigger>
        <x-jds::select.popover>
            <x-jds::list-box>
                <x-jds::list-box.item value="cat" text-value="Cat">
                    Cat
                    <x-jds::list-box.item-indicator />
                </x-jds::list-box.item>
                <x-jds::list-box.item value="dog" text-value="Dog">
                    Dog
                    <x-jds::list-box.item-indicator />
                </x-jds::list-box.item>
                <x-jds::list-box.item value="bird" text-value="Bird">
                    Bird
                    <x-jds::list-box.item-indicator />
                </x-jds::list-box.item>
            </x-jds::list-box>
        </x-jds::select.popover>
    </x-jds::select>
</div>
