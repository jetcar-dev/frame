<x-jds::autocomplete style="width:min(100%, 256px)" selection-mode="single" placeholder="Select a country">
    <x-jds::label>Country</x-jds::label>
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
                    <x-jds::search-field.input aria-label="Search countries" placeholder="Search countries..." />
                    <x-jds::search-field.clear-button />
                </x-jds::search-field.group>
            </x-jds::search-field>
            <x-jds::list-box>
                @foreach ([
                    'North America' => ['usa' => 'United States', 'canada' => 'Canada', 'mexico' => 'Mexico'],
                    'Europe' => ['uk' => 'United Kingdom', 'france' => 'France', 'germany' => 'Germany', 'spain' => 'Spain', 'italy' => 'Italy'],
                    'Asia' => ['japan' => 'Japan', 'china' => 'China', 'india' => 'India', 'south-korea' => 'South Korea'],
                ] as $region => $countries)
                    <x-jds::list-box.section>
                        <x-jds::list-box.section-header>{{ $region }}</x-jds::list-box.section-header>
                        @foreach ($countries as $value => $label)
                            <x-jds::list-box.item :value="$value" :text-value="$label">
                                <x-jds::label>{{ $label }}</x-jds::label>
                                <x-jds::list-box.item-indicator />
                            </x-jds::list-box.item>
                        @endforeach
                    </x-jds::list-box.section>
                @endforeach
            </x-jds::list-box>
            <x-jds::autocomplete.empty-state>No results found</x-jds::autocomplete.empty-state>
        </x-jds::autocomplete.filter>
    </x-jds::autocomplete.popover>
</x-jds::autocomplete>
