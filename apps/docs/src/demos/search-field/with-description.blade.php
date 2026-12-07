<div style="display:flex; flex-direction:column; gap:16px; width:min(100%, 336px)">
    <x-jds::search-field name="search">
        <x-jds::label>Search products</x-jds::label>
        <x-jds::search-field.group>
            <x-jds::search-field.search-icon />
            <x-jds::search-field.input placeholder="Search products..." />
            <x-jds::search-field.clear-button />
        </x-jds::search-field.group>
        <x-jds::description>Enter keywords to search for products</x-jds::description>
    </x-jds::search-field>
    <x-jds::search-field name="search-users">
        <x-jds::label>Search users</x-jds::label>
        <x-jds::search-field.group>
            <x-jds::search-field.search-icon />
            <x-jds::search-field.input placeholder="Search users..." />
            <x-jds::search-field.clear-button />
        </x-jds::search-field.group>
        <x-jds::description>Search by name, email, or username</x-jds::description>
    </x-jds::search-field>
</div>
