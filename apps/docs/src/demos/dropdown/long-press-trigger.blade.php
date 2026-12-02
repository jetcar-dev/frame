<x-jds::dropdown trigger="long-press">
    <x-jds::button aria-label="Menu" variant="secondary">Long Press</x-jds::button>
    <x-jds::dropdown.popover>
        <x-jds::dropdown.menu>
            <x-jds::dropdown.item id="new-file">
                <x-jds::label>New file</x-jds::label>
            </x-jds::dropdown.item>
            <x-jds::dropdown.item id="open-file">
                <x-jds::label>Open file</x-jds::label>
            </x-jds::dropdown.item>
            <x-jds::dropdown.item id="save-file">
                <x-jds::label>Save file</x-jds::label>
            </x-jds::dropdown.item>
            <x-jds::dropdown.item id="delete-file" variant="danger">
                <x-jds::label>Delete file</x-jds::label>
            </x-jds::dropdown.item>
        </x-jds::dropdown.menu>
    </x-jds::dropdown.popover>
</x-jds::dropdown>
