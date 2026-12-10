<x-jds::inline-select aria-label="Permission" default-value="editor">
    <x-jds::inline-select.trigger>
        <x-jds::inline-select.value />
        <x-jds::inline-select.indicator><svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="m4 6 4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" /></svg></x-jds::inline-select.indicator>
    </x-jds::inline-select.trigger>
    <x-jds::inline-select.popover style="width:124px; min-width:0;">
        <x-jds::list-box>
            <x-jds::list-box.item value="viewer">Viewer<x-jds::list-box.item-indicator /></x-jds::list-box.item>
            <x-jds::list-box.item value="editor">Editor<x-jds::list-box.item-indicator /></x-jds::list-box.item>
            <x-jds::list-box.item value="admin">Admin<x-jds::list-box.item-indicator /></x-jds::list-box.item>
        </x-jds::list-box>
    </x-jds::inline-select.popover>
</x-jds::inline-select>
