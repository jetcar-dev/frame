<form style="width: min(100%, 16rem); display: grid; gap: 1rem;">
    <x-jds::autocomplete name="state" is-required placeholder="Select a state">
        <x-jds::label>State <span aria-hidden="true">*</span></x-jds::label>
        <x-jds::autocomplete.trigger>
            <x-jds::autocomplete.value />
            <x-jds::autocomplete.indicator />
        </x-jds::autocomplete.trigger>
        <x-jds::field-error>Choose a state.</x-jds::field-error>
        <x-jds::autocomplete.popover>
            <x-jds::autocomplete.filter>
                <x-jds::search-field variant="secondary">
                    <x-jds::search-field.group>
                        <x-jds::search-field.search-icon />
                        <x-jds::search-field.input aria-label="Search states" placeholder="Search..." />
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
    <x-jds::button type="submit">Submit</x-jds::button>
</form>
