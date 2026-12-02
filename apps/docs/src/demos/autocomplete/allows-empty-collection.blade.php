<x-jds::autocomplete style="width: 16rem; max-width: 100%;" allows-empty-collection placeholder="Select one">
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
            <x-jds::list-box></x-jds::list-box>
            <x-jds::autocomplete.empty-state>No options available.</x-jds::autocomplete.empty-state>
        </x-jds::autocomplete.filter>
    </x-jds::autocomplete.popover>
</x-jds::autocomplete>
