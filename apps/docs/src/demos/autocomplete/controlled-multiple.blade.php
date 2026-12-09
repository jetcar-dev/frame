<div style="display: grid; gap: .75rem; width: min(100%, 16rem);">
    <x-jds::autocomplete id="controlled-multiple" :default-value="['california', 'texas']" selection-mode="multiple" placeholder="Select states">
        <x-jds::label>States</x-jds::label>
        <x-jds::autocomplete.trigger>
            <x-jds::autocomplete.value />
            <x-jds::autocomplete.indicator />
            <x-slot:clear>
                <x-jds::autocomplete.clear-button />
            </x-slot:clear>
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
                    @foreach (['california' => 'California', 'texas' => 'Texas', 'florida' => 'Florida', 'new-york' => 'New York', 'illinois' => 'Illinois', 'pennsylvania' => 'Pennsylvania'] as $value => $label)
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
    <output id="selected-multiple" style="font-size:14px; color:var(--jds-muted)">Selected: california, texas</output>
</div>

<script>
    const autocomplete = document.getElementById('controlled-multiple');
    const selection = document.getElementById('selected-multiple');
    autocomplete.addEventListener('change', () => {
        const selected = autocomplete.value.join(', ');
        selection.textContent = 'Selected: ' + (selected || 'None');
    });
</script>
