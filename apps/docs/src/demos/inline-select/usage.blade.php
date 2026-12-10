<x-jds::inline-select aria-label="Language" name="language" default-value="en">
    <x-jds::inline-select.trigger>
        <x-jds::inline-select.value />
        <x-jds::inline-select.indicator />
    </x-jds::inline-select.trigger>
    <x-jds::inline-select.popover style="width:140px;">
        <x-jds::list-box>
            <x-jds::list-box.item value="en">English<x-jds::list-box.item-indicator /></x-jds::list-box.item>
            <x-jds::list-box.item value="es">Spanish<x-jds::list-box.item-indicator /></x-jds::list-box.item>
            <x-jds::list-box.item value="fr">French<x-jds::list-box.item-indicator /></x-jds::list-box.item>
            <x-jds::list-box.item value="ja">Japanese<x-jds::list-box.item-indicator /></x-jds::list-box.item>
        </x-jds::list-box>
    </x-jds::inline-select.popover>
</x-jds::inline-select>
