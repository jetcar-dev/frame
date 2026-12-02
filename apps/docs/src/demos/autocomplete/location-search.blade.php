<x-jds::autocomplete style="width:min(100%, 256px)" selection-mode="single" placeholder="Search for a city">
    <x-jds::label>City</x-jds::label>
    <x-jds::autocomplete.trigger>
        <x-jds::autocomplete.value />
        <x-slot:clear><x-jds::autocomplete.clear-button /></x-slot:clear>
        <x-jds::autocomplete.indicator />
    </x-jds::autocomplete.trigger>
    <x-jds::autocomplete.popover>
        <x-jds::autocomplete.filter>
            <x-jds::search-field variant="secondary">
                <x-jds::search-field.group>
                    <x-jds::search-field.search-icon />
                    <x-jds::search-field.input aria-label="Search cities" placeholder="Search cities..." />
                    <x-jds::search-field.clear-button />
                </x-jds::search-field.group>
            </x-jds::search-field>
            <x-jds::list-box>
                @foreach ([
                    'New York' => 'USA', 'Los Angeles' => 'USA', 'Chicago' => 'USA', 'London' => 'UK',
                    'Paris' => 'France', 'Tokyo' => 'Japan', 'Sydney' => 'Australia', 'Toronto' => 'Canada',
                    'Berlin' => 'Germany', 'Madrid' => 'Spain',
                ] as $city => $country)
                    <x-jds::list-box.item :value="$city" :text-value="$city">
                        <div style="display:flex; flex-direction:column">
                            <x-jds::label>{{ $city }}</x-jds::label>
                            <x-jds::description>{{ $country }}</x-jds::description>
                        </div>
                        <x-jds::list-box.item-indicator />
                    </x-jds::list-box.item>
                @endforeach
            </x-jds::list-box>
            <x-jds::autocomplete.empty-state>No results found</x-jds::autocomplete.empty-state>
        </x-jds::autocomplete.filter>
    </x-jds::autocomplete.popover>
</x-jds::autocomplete>
