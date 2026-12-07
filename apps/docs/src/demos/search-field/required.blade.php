<div style="display:flex; flex-direction:column; gap:16px; width:min(100%, 336px)">
    <x-jds::search-field is-required name="search">
        <x-jds::label>Search</x-jds::label>
        <x-jds::search-field.group>
            <x-jds::search-field.search-icon />
            <x-jds::search-field.input placeholder="Search..." />
            <x-jds::search-field.clear-button />
        </x-jds::search-field.group>
    </x-jds::search-field>
    <x-jds::search-field is-required name="search-query">
        <x-jds::label>Search query</x-jds::label>
        <x-jds::search-field.group>
            <x-jds::search-field.search-icon />
            <x-jds::search-field.input placeholder="Enter search query..." minlength="3" />
            <x-jds::search-field.clear-button />
        </x-jds::search-field.group>
        <x-jds::description>Minimum 3 characters required</x-jds::description>
    </x-jds::search-field>
</div>
