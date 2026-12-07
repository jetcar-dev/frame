<x-jds::search-field id="validated-search" name="search" is-required style="width:min(100%, 336px)">
    <x-jds::label>Search</x-jds::label>
    <x-jds::search-field.group>
        <x-jds::search-field.search-icon />
        <x-jds::search-field.input placeholder="Search..." minlength="3" />
        <x-jds::search-field.clear-button />
    </x-jds::search-field.group>
    <x-jds::description>Enter at least 3 characters to search</x-jds::description>
    <x-jds::field-error>Search query must be at least 3 characters</x-jds::field-error>
</x-jds::search-field>

<script>
    const input = document.getElementById('validated-search');

    function validationState() {
        const invalid = input.value.length > 0 && input.value.length < 3;
        input.setAttribute('aria-invalid', String(invalid));
    }

    input.addEventListener('input', validationState);
</script>
