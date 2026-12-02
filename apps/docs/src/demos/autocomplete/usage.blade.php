<x-jds::autocomplete style="width: 16rem; max-width: 100%;" selection-mode="multiple" placeholder="Select states">
    <x-jds::label>States to Visit</x-jds::label>
    <x-jds::autocomplete.trigger>
        <x-jds::autocomplete.value style="white-space:normal">
            <span class="jds-tag jds-tag--default jds-tag--sm" style="margin-inline-end:4px" data-select-text></span>
        </x-jds::autocomplete.value>
        <x-jds::autocomplete.indicator />
    </x-jds::autocomplete.trigger>
    <x-jds::autocomplete.popover>
        <x-jds::autocomplete.filter>
            <x-jds::search-field variant="secondary">
                <x-jds::search-field.group>
                    <x-jds::search-field.search-icon />
                    <x-jds::search-field.input aria-label="Search options" placeholder="Search..." />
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
