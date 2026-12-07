<div style="display:flex; flex-direction:column; gap:16px; width:min(100%, 336px)">
    <x-jds::search-field is-invalid is-required name="search" value="ab">
        <x-jds::label>Search</x-jds::label>
        <x-jds::search-field.group>
            <x-jds::search-field.search-icon />
            <x-jds::search-field.input placeholder="Search..." />
            <x-jds::search-field.clear-button />
        </x-jds::search-field.group>
        <x-jds::field-error>Search query must be at least 3 characters</x-jds::field-error>
    </x-jds::search-field>
    <x-jds::search-field is-invalid name="search-invalid">
        <x-jds::label>Search</x-jds::label>
        <x-jds::search-field.group>
            <x-jds::search-field.search-icon />
            <x-jds::search-field.input placeholder="Search..." value="invalid@query" />
            <x-jds::search-field.clear-button />
        </x-jds::search-field.group>
        <x-jds::field-error>Invalid characters in search query</x-jds::field-error>
    </x-jds::search-field>
</div>
