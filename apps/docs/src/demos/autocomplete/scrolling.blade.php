<x-jds::autocomplete style="width: 16rem; max-width: 100%;" placeholder="Select a city">
    <x-jds::label>City</x-jds::label>
    <x-jds::autocomplete.trigger>
        <x-jds::autocomplete.value />
        <x-jds::autocomplete.indicator />
    </x-jds::autocomplete.trigger>
    <x-jds::autocomplete.popover>
        <x-jds::autocomplete.filter>
            <x-jds::search-field variant="secondary">
                <x-jds::search-field.group>
                    <x-jds::search-field.search-icon />
                    <x-jds::search-field.input aria-label="Search cities" placeholder="Search..." />
                    <x-jds::search-field.clear-button />
                </x-jds::search-field.group>
            </x-jds::search-field>
            <x-jds::list-box>
                @foreach (['Seoul', 'Busan', 'Jeju', 'Tokyo', 'Osaka', 'Taipei', 'Singapore', 'Bangkok', 'Hanoi', 'Paris', 'Berlin', 'London', 'Madrid', 'Rome', 'Lisbon', 'Vienna'] as $city)
                    <x-jds::list-box.item :value="$city" :text-value="$city">
                        <x-jds::label>{{ $city }}</x-jds::label>
                        <x-jds::list-box.item-indicator />
                    </x-jds::list-box.item>
                @endforeach
            </x-jds::list-box>
            <x-jds::autocomplete.empty-state>No results found</x-jds::autocomplete.empty-state>
        </x-jds::autocomplete.filter>
    </x-jds::autocomplete.popover>
</x-jds::autocomplete>
