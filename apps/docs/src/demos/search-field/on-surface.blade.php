<x-jds::surface style="display:flex; flex-direction:column; gap:16px; box-sizing:border-box; width:min(100%, 384px); border-radius:24px; padding:24px">
    <x-jds::search-field name="search" variant="secondary">
        <x-jds::label>Search</x-jds::label>
        <x-jds::search-field.group>
            <x-jds::search-field.search-icon />
            <x-jds::search-field.input placeholder="Search..." />
            <x-jds::search-field.clear-button />
        </x-jds::search-field.group>
        <x-jds::description>Enter keywords to search</x-jds::description>
    </x-jds::search-field>
    <x-jds::search-field name="search-2" variant="secondary">
        <x-jds::label>Advanced search</x-jds::label>
        <x-jds::search-field.group>
            <x-jds::search-field.search-icon />
            <x-jds::search-field.input placeholder="Advanced search..." />
            <x-jds::search-field.clear-button />
        </x-jds::search-field.group>
        <x-jds::description>Use filters to refine your search</x-jds::description>
    </x-jds::search-field>
</x-jds::surface>
