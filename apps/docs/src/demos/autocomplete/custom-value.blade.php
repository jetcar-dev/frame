<x-jds::autocomplete style="width: 16rem; max-width: 100%;" default-value="usd" placeholder="Select a currency">
    <x-jds::label>Currency</x-jds::label>
    <x-jds::autocomplete.trigger>
        <x-jds::autocomplete.value>
            <span data-select-text></span>
        </x-jds::autocomplete.value>
        <x-jds::autocomplete.indicator />
    </x-jds::autocomplete.trigger>
    <x-jds::autocomplete.popover>
        <x-jds::autocomplete.filter>
            <x-jds::search-field variant="secondary">
                <x-jds::search-field.group>
                    <x-jds::search-field.search-icon />
                    <x-jds::search-field.input aria-label="Search currencies" placeholder="Search currencies..." />
                    <x-jds::search-field.clear-button />
                </x-jds::search-field.group>
            </x-jds::search-field>
            <x-jds::list-box>
                @foreach ([
                    ['usd', '$', 'US Dollar'], ['eur', '€', 'Euro'], ['gbp', '£', 'British Pound'],
                    ['jpy', '¥', 'Japanese Yen'], ['chf', '₣', 'Swiss Franc'],
                ] as [$value, $symbol, $currency])
                    <x-jds::list-box.item :value="$value" :text-value="$symbol.' '.strtoupper($value).' '.$currency">
                        <div style="display:flex; flex-direction:column">
                            <x-jds::label>{{ strtoupper($value) }}</x-jds::label>
                            <x-jds::description>{{ $currency }}</x-jds::description>
                        </div>
                        <x-jds::list-box.item-indicator />
                    </x-jds::list-box.item>
                @endforeach
            </x-jds::list-box>
            <x-jds::autocomplete.empty-state>No results found</x-jds::autocomplete.empty-state>
        </x-jds::autocomplete.filter>
    </x-jds::autocomplete.popover>
</x-jds::autocomplete>
