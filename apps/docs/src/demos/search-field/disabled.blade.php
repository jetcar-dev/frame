<div style="display:flex; flex-direction:column; gap:16px; width:min(100%, 336px)">
    <x-jds::search-field is-disabled name="search" value="Disabled search">
        <x-jds::label>Search</x-jds::label>
        <x-jds::search-field.group>
            <x-jds::search-field.search-icon />
            <x-jds::search-field.input placeholder="Search..." />
            <x-jds::search-field.clear-button />
        </x-jds::search-field.group>
        <x-jds::description>This search field is disabled</x-jds::description>
    </x-jds::search-field>
    <x-jds::search-field is-disabled name="search-empty">
        <x-jds::label>Search</x-jds::label>
        <x-jds::search-field.group>
            <x-jds::search-field.search-icon />
            <x-jds::search-field.input placeholder="Search..." />
            <x-jds::search-field.clear-button />
        </x-jds::search-field.group>
        <x-jds::description>This search field is disabled</x-jds::description>
    </x-jds::search-field>
</div>
