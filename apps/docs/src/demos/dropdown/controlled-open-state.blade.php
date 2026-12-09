<div style="display: flex; flex-direction: column; align-items: center; gap: 1rem; min-width: min(24rem, 100%);">
    <p style="font-size: 0.875rem; color: var(--jds-muted);">Dropdown is: <strong id="dropdown-status">closed</strong></p>
    <x-jds::dropdown id="controlled-dropdown" :is-open="false">
        <x-jds::button aria-label="Menu" variant="secondary">Actions</x-jds::button>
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
</div>
<script>
    const dropdown = document.getElementById('controlled-dropdown');
    dropdown.addEventListener('openchange', (event) => {
        dropdown.isOpen = event.detail.isOpen;
        document.getElementById('dropdown-status').textContent = dropdown.isOpen ? 'open' : 'closed';
    });
</script>
