<div style="display: grid; gap: .75rem; width: min(100%, 16rem);">
    <x-jds::autocomplete id="state-picker" placeholder="Select one">
        <x-jds::label>State</x-jds::label>
        <x-jds::autocomplete.trigger>
            <x-jds::autocomplete.value />
            <x-jds::autocomplete.indicator />
        </x-jds::autocomplete.trigger>
        <x-jds::autocomplete.popover>
            <x-jds::autocomplete.filter>
                <x-jds::search-field variant="secondary">
                    <x-jds::search-field.group>
                        <x-jds::search-field.search-icon />
                        <x-jds::search-field.input aria-label="Search states" placeholder="Search states..." />
                        <x-jds::search-field.clear-button />
                    </x-jds::search-field.group>
                </x-jds::search-field>
                <x-jds::list-box>
                    @foreach (['florida' => 'Florida', 'delaware' => 'Delaware', 'california' => 'California', 'texas' => 'Texas', 'new-york' => 'New York', 'washington' => 'Washington'] as $value => $label)
                        <x-jds::list-box.item :value="$value" :text-value="$label">
                            <x-jds::label>{{ $label }}</x-jds::label>
                            <x-jds::list-box.item-indicator />
                        </x-jds::list-box.item>
                    @endforeach
                </x-jds::list-box>
                <x-jds::autocomplete.empty-state>No results found</x-jds::autocomplete.empty-state>
            </x-jds::autocomplete.filter>
        </x-jds::autocomplete.popover>
    </x-jds::autocomplete>
    <p id="state-picker-status" style="margin:0; font-size:14px; color:var(--jds-muted)">Autocomplete is closed</p>
</div>

<script>
    const autocomplete = document.getElementById('state-picker');
    const status = document.getElementById('state-picker-status');
    autocomplete.addEventListener('openchange', event => {
        status.textContent = 'Autocomplete is ' + (event.detail ? 'open' : 'closed');
    });
</script>
