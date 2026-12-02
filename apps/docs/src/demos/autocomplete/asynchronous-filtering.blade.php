<x-jds::autocomplete style="width: 16rem; max-width: 100%;" id="state-search" allows-empty-collection placeholder="Select a state">
    <x-jds::label>State</x-jds::label>
    <x-jds::autocomplete.trigger>
        <x-jds::autocomplete.value />
        <x-jds::autocomplete.indicator />
    </x-jds::autocomplete.trigger>
    <x-jds::autocomplete.popover>
        <x-jds::autocomplete.filter data-manual-filter>
            <x-jds::search-field variant="secondary">
                <x-jds::search-field.group>
                    <x-jds::search-field.search-icon />
                    <x-jds::search-field.input aria-label="Search states" placeholder="Search..." />
                    <x-jds::search-field.clear-button />
                </x-jds::search-field.group>
            </x-jds::search-field>
            <x-jds::list-box id="state-search-results"></x-jds::list-box>
            <x-jds::autocomplete.empty-state>Search to find a state.</x-jds::autocomplete.empty-state>
        </x-jds::autocomplete.filter>
    </x-jds::autocomplete.popover>
</x-jds::autocomplete>

<script>
    const autocomplete = document.getElementById('state-search');
    const list = document.getElementById('state-search-results');
    const states = ['California', 'Florida', 'New York', 'Texas', 'Washington'];
    let timer;

    autocomplete.addEventListener('filterchange', event => {
        const query = event.detail.trim().toLowerCase();
        clearTimeout(timer);
        if (!query) {
            list.replaceChildren();
            return;
        }

        timer = setTimeout(() => {
            const matches = states.filter(state => state.toLowerCase().includes(query));
            list.replaceChildren(...matches.map(state => {
                const option = document.createElement('div');
                option.className = 'jds-list-box-item';
                option.dataset.slot = 'list-box-item';
                option.dataset.key = state;
                option.dataset.textValue = state;
                option.setAttribute('role', 'option');
                option.textContent = state;
                return option;
            }));
        }, 200);
    });
</script>
