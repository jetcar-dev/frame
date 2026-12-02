<x-jds::autocomplete style="width: 16rem; max-width: 100%;" placeholder="Select one">
    <x-jds::label>State</x-jds::label>
    <x-jds::autocomplete.trigger>
        <x-jds::autocomplete.value />
        <x-jds::autocomplete.indicator>
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                <path d="m5 6 3-3 3 3M5 10l3 3 3-3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </x-jds::autocomplete.indicator>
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
