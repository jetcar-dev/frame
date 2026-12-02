<x-jds::dropdown>
    <x-jds::button aria-label="Menu" variant="secondary">Actions</x-jds::button>
    <x-jds::dropdown.popover>
        <x-jds::dropdown.menu id="action-menu">
            <x-jds::dropdown.item id="new-file">
                <x-jds::label>New file</x-jds::label>
            </x-jds::dropdown.item>
            <x-jds::dropdown.item id="copy-link">
                <x-jds::label>Copy link</x-jds::label>
            </x-jds::dropdown.item>
            <x-jds::dropdown.item id="edit-file">
                <x-jds::label>Edit file</x-jds::label>
            </x-jds::dropdown.item>
            <x-jds::dropdown.item id="delete-file" variant="danger">
                <x-jds::label>Delete file</x-jds::label>
            </x-jds::dropdown.item>
        </x-jds::dropdown.menu>
    </x-jds::dropdown.popover>
</x-jds::dropdown>
<script>
    const menu = document.getElementById('action-menu');
    menu.addEventListener('action', (action) => {
        console.log(`Selected: ${action.detail.key}`);
    });
</script>
