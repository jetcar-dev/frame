<x-jds::surface variant="secondary" style="width: min(100%, 20rem); padding: 1rem; border-radius: var(--jds-radius);">
    <x-jds::autocomplete variant="secondary" full-width placeholder="Select one">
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
</x-jds::surface>
