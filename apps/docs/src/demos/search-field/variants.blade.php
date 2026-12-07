<div style="display:flex; flex-direction:column; gap:16px; width:min(100%, 336px)">
    <x-jds::search-field name="primary-search" variant="primary">
        <x-jds::label>Primary variant</x-jds::label>
        <x-jds::search-field.group>
            <x-jds::search-field.search-icon />
            <x-jds::search-field.input placeholder="Search..." />
            <x-jds::search-field.clear-button />
        </x-jds::search-field.group>
    </x-jds::search-field>
    <x-jds::search-field name="secondary-search" variant="secondary">
        <x-jds::label>Secondary variant</x-jds::label>
        <x-jds::search-field.group>
            <x-jds::search-field.search-icon />
            <x-jds::search-field.input placeholder="Search..." />
            <x-jds::search-field.clear-button />
        </x-jds::search-field.group>
    </x-jds::search-field>
</div>
