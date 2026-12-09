<x-jds::search-field class="docs-query" name="docs" variant="secondary">
    <x-jds::label>Search docs</x-jds::label>
    <x-jds::search-field.group>
        <x-jds::search-field.search-icon />
        <x-jds::search-field.input placeholder="Components, guides..." />
        <x-jds::search-field.clear-button />
    </x-jds::search-field.group>
</x-jds::search-field>

<style>
    .docs-query { width: min(100%, 256px); }
    .docs-query .jds-label { color: var(--jds-foreground); font-weight: 500; }
    .docs-query .jds-search-field__group { border-radius: 0.75rem; }
    .docs-query .jds-search-field__search-icon,
    .docs-query .jds-search-field__clear-button,
    .docs-query .jds-search-field__input::placeholder { color: var(--jds-muted); }
</style>
