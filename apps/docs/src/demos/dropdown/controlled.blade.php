<div style="display: flex; flex-direction: column; align-items: center; gap: 1rem; min-width: min(24rem, 100%);">
    <p style="font-size: 0.875rem; color: var(--jds-muted);">Selected: <span id="dropdown-selected" aria-live="polite">bold</span></p>
    <x-jds::dropdown>
        <x-jds::button aria-label="Menu" variant="secondary">Actions</x-jds::button>
        <x-jds::dropdown.popover>
            <x-jds::dropdown.menu id="formatting" selection-mode="multiple" :selected-keys="['bold']">
                <x-jds::dropdown.item id="bold">
                    <x-jds::label>Bold</x-jds::label>
                    <x-jds::dropdown.item-indicator />
                </x-jds::dropdown.item>
                <x-jds::dropdown.item id="italic">
                    <x-jds::label>Italic</x-jds::label>
                    <x-jds::dropdown.item-indicator />
                </x-jds::dropdown.item>
                <x-jds::dropdown.item id="underline">
                    <x-jds::label>Underline</x-jds::label>
                    <x-jds::dropdown.item-indicator />
                </x-jds::dropdown.item>
            </x-jds::dropdown.menu>
        </x-jds::dropdown.popover>
    </x-jds::dropdown>
</div>

<script>
    const menu = document.getElementById('formatting');
    const summary = document.getElementById('dropdown-selected');

    menu.addEventListener('selectionchange', (event) => {
        menu.selectedKeys = event.detail.selectedKeys;
        summary.textContent = menu.selectedKeys.join(', ') || 'None';
    });
</script>
