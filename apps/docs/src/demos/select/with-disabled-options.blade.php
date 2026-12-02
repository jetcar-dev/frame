<x-jds::select :disabled-keys="['cat', 'kangaroo']" placeholder="Select an animal" style="width: min(100%, 16rem);">
    <x-jds::label>Animal</x-jds::label>
    <x-jds::select.trigger>
        <x-jds::select.value />
        <x-jds::select.indicator />
    </x-jds::select.trigger>
    <x-jds::select.popover>
        <x-jds::list-box>
            <x-jds::list-box.item value="dog" text-value="Dog">
                Dog
                <x-jds::list-box.item-indicator />
            </x-jds::list-box.item>
            <x-jds::list-box.item value="cat" text-value="Cat">
                Cat
                <x-jds::list-box.item-indicator />
            </x-jds::list-box.item>
            <x-jds::list-box.item value="bird" text-value="Bird">
                Bird
                <x-jds::list-box.item-indicator />
            </x-jds::list-box.item>
            <x-jds::list-box.item value="kangaroo" text-value="Kangaroo">
                Kangaroo
                <x-jds::list-box.item-indicator />
            </x-jds::list-box.item>
            <x-jds::list-box.item value="elephant" text-value="Elephant">
                Elephant
                <x-jds::list-box.item-indicator />
            </x-jds::list-box.item>
            <x-jds::list-box.item value="tiger" text-value="Tiger">
                Tiger
                <x-jds::list-box.item-indicator />
            </x-jds::list-box.item>
        </x-jds::list-box>
    </x-jds::select.popover>
</x-jds::select>
