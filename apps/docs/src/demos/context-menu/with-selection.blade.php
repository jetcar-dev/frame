<x-jds::context-menu style="width: min(100%, 20rem);">
    <x-jds::context-menu.trigger tabindex="0" style="display: grid; place-items: center; box-sizing: border-box; width: 100%; height: 12rem; padding: 1rem; border: 1px dashed var(--jds-border); border-radius: calc(var(--jds-radius) * 1.5); color: var(--jds-muted); font-size: .875rem; text-align: center; user-select: none;">
        Right-click to change view
    </x-jds::context-menu.trigger>
    <x-jds::context-menu.popover>
        <x-jds::context-menu.menu aria-label="보기 모드" selection-mode="single" :default-selected-keys="['grid']" disallow-empty-selection>
            <x-jds::context-menu.section>
                <x-jds::context-menu.section-header>View</x-jds::context-menu.section-header>
                <x-jds::context-menu.item id="grid">
                    <x-jds::context-menu.item-indicator />
                    <x-jds::label>Grid</x-jds::label>
                </x-jds::context-menu.item>
                <x-jds::context-menu.item id="list">
                    <x-jds::context-menu.item-indicator />
                    <x-jds::label>List</x-jds::label>
                </x-jds::context-menu.item>
                <x-jds::context-menu.item id="columns">
                    <x-jds::context-menu.item-indicator />
                    <x-jds::label>Columns</x-jds::label>
                </x-jds::context-menu.item>
            </x-jds::context-menu.section>
        </x-jds::context-menu.menu>
    </x-jds::context-menu.popover>
</x-jds::context-menu>
