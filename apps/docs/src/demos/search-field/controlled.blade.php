<div style="display:flex; flex-direction:column; gap:16px; width:min(100%, 336px)">
    <x-jds::search-field id="controlled-search" name="search">
        <x-jds::label>Search</x-jds::label>
        <x-jds::search-field.group>
            <x-jds::search-field.search-icon />
            <x-jds::search-field.input placeholder="Search..." />
            <x-jds::search-field.clear-button />
        </x-jds::search-field.group>
        <x-jds::description>Current value: <output id="search-value">(empty)</output></x-jds::description>
    </x-jds::search-field>
    <div style="display:flex; gap:8px">
        <x-jds::button variant="tertiary" id="clear-query">Clear</x-jds::button>
        <x-jds::button variant="tertiary" id="set-example-query">Set example</x-jds::button>
    </div>
</div>

<script>
    const input = document.getElementById('controlled-search');
    const output = document.getElementById('search-value');

    function setQuery(value) {
        input.value = value;
        input.dispatchEvent(new Event('input', {bubbles: true}));
    }

    input.addEventListener('input', () => {
        output.value = input.value || '(empty)';
    });

    document.getElementById('clear-query').addEventListener('click', () => setQuery(''));
    document.getElementById('set-example-query').addEventListener('click', () => setQuery('example query'));
</script>
