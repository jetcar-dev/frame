<x-jds::context-menu style="width: min(100%, 20rem);">
    <x-jds::context-menu.trigger tabindex="0" style="display: grid; place-items: center; box-sizing: border-box; width: 100%; height: 12rem; padding: 1rem; border: 1px dashed var(--jds-border); border-radius: calc(var(--jds-radius) * 1.5); color: var(--jds-muted); font-size: .875rem; text-align: center; user-select: none;">
        Long-press here (touch devices)
    </x-jds::context-menu.trigger>
    <x-jds::context-menu.popover>
        <x-jds::context-menu.menu aria-label="메뉴 동작">
            <x-jds::context-menu.item id="select">
                <x-jds::label>Select</x-jds::label>
            </x-jds::context-menu.item>
            <x-jds::context-menu.item id="select-all">
                <x-jds::label>Select All</x-jds::label>
            </x-jds::context-menu.item>
            <x-jds::context-menu.separator style="margin-block: .25rem;" />
            <x-jds::context-menu.item id="cut">
                <x-jds::label>Cut</x-jds::label>
            </x-jds::context-menu.item>
            <x-jds::context-menu.item id="copy">
                <x-jds::label>Copy</x-jds::label>
            </x-jds::context-menu.item>
            <x-jds::context-menu.item id="paste">
                <x-jds::label>Paste</x-jds::label>
            </x-jds::context-menu.item>
        </x-jds::context-menu.menu>
    </x-jds::context-menu.popover>
</x-jds::context-menu>
