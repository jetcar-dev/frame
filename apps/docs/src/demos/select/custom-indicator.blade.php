{{-- Icon from Gravity UI Icons. Copyright (c) 2022 YANDEX LLC. MIT, see ../button-group/LICENSE. --}}
<x-jds::select placeholder="Select one" style="width: min(100%, 16rem);">
    <x-jds::label>State</x-jds::label>
    <x-jds::select.trigger>
        <x-jds::select.value />
        <x-jds::select.indicator>
            <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="none" viewBox="0 0 16 16"><g clip-path="url(#a)"><path fill="currentColor" fill-rule="evenodd" d="M3.58 4.109a.75.75 0 0 0 1.061 1.06L8 1.811l3.354 3.353a.75.75 0 0 0 1.06-1.06L8.53.22a.75.75 0 0 0-1.06 0zm8.84 7.782a.75.75 0 1 0-1.061-1.06l-3.36 3.358-3.353-3.353a.75.75 0 1 0-1.06 1.06L7.47 15.78a.75.75 0 0 0 1.06 0z" clip-rule="evenodd" /></g><defs><clipPath id="a"><path fill="currentColor" d="M0 0h16v16H0z" /></clipPath></defs></svg>
        </x-jds::select.indicator>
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
