<x-jds::dropdown>
    <x-jds::button aria-label="Menu" variant="secondary">Actions</x-jds::button>
    <x-jds::dropdown.popover>
        <x-jds::dropdown.menu id="shortcut-actions">
            <x-jds::dropdown.item id="new">
                <x-jds::label>New</x-jds::label>
                <x-jds::kbd variant="light" style="margin-inline-start: auto;" aria-hidden="true">
                    <x-jds::kbd.abbr key-value="command" />
                    <x-jds::kbd.content>N</x-jds::kbd.content>
                </x-jds::kbd>
            </x-jds::dropdown.item>
            <x-jds::dropdown.item id="open">
                <x-jds::label>Open</x-jds::label>
                <x-jds::kbd variant="light" style="margin-inline-start: auto;" aria-hidden="true">
                    <x-jds::kbd.abbr key-value="command" />
                    <x-jds::kbd.content>O</x-jds::kbd.content>
                </x-jds::kbd>
            </x-jds::dropdown.item>
            <x-jds::dropdown.item id="save">
                <x-jds::label>Save</x-jds::label>
                <x-jds::kbd variant="light" style="margin-inline-start: auto;" aria-hidden="true">
                    <x-jds::kbd.abbr key-value="command" />
                    <x-jds::kbd.content>S</x-jds::kbd.content>
                </x-jds::kbd>
            </x-jds::dropdown.item>
            <x-jds::dropdown.item id="delete" variant="danger">
                <x-jds::label>Delete</x-jds::label>
                <x-jds::kbd variant="light" style="margin-inline-start: auto;" aria-hidden="true">
                    <x-jds::kbd.abbr key-value="command" />
                    <x-jds::kbd.abbr key-value="shift" />
                    <x-jds::kbd.content>D</x-jds::kbd.content>
                </x-jds::kbd>
            </x-jds::dropdown.item>
        </x-jds::dropdown.menu>
    </x-jds::dropdown.popover>
</x-jds::dropdown>

<script>
    document.getElementById('shortcut-actions').addEventListener('action', (event) => {
        console.log(`Selected: ${event.detail.key}`);
    });
</script>
