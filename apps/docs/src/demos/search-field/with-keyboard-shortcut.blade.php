<div style="display:flex; flex-direction:column; gap:16px; width:min(100%, 336px)">
    <x-jds::search-field id="shortcut-search" name="search" aria-keyshortcuts="Shift+S">
        <x-jds::label>Search</x-jds::label>
        <x-jds::search-field.group>
            <x-jds::search-field.search-icon />
            <x-jds::search-field.input placeholder="Search..." />
            <x-jds::search-field.clear-button />
        </x-jds::search-field.group>
        <x-jds::description>Use keyboard shortcut to quickly focus this field</x-jds::description>
    </x-jds::search-field>
    <div style="display:flex; align-items:center; flex-wrap:wrap; gap:8px; font-size:.875rem; color:var(--jds-muted)">
        <span>Press</span>
        <x-jds::kbd>
            <x-jds::kbd.abbr key-value="shift" />
            <x-jds::kbd.content>S</x-jds::kbd.content>
        </x-jds::kbd>
        <span>to focus the search field</span>
    </div>
</div>

<script>
    const input = document.getElementById('shortcut-search');

    document.addEventListener('keydown', (event) => {
        if (event.defaultPrevented || event.isComposing) return;
        if (event.key === 'Escape' && document.activeElement === input) {
            input.blur();
        } else if (event.shiftKey && event.key.toLowerCase() === 's' && !event.metaKey && !event.ctrlKey && !event.altKey
            && !event.target.closest('input, textarea, [contenteditable]')) {
            event.preventDefault();
            input.focus();
        }
    });
</script>
