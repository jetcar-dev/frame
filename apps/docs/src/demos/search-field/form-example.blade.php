<form id="search-form" style="display:flex; flex-direction:column; gap:16px; width:min(100%, 280px)">
    <x-jds::search-field id="search-products" name="search" is-required>
        <x-jds::label>Search products</x-jds::label>
        <x-jds::search-field.group>
            <x-jds::search-field.search-icon />
            <x-jds::search-field.input placeholder="Search products..." minlength="3" />
            <x-jds::search-field.clear-button />
        </x-jds::search-field.group>
        <x-jds::description>Enter at least 3 characters to search</x-jds::description>
        <x-jds::field-error>Search query must be at least 3 characters</x-jds::field-error>
    </x-jds::search-field>
    <x-jds::button id="search-submit" type="submit" full-width is-disabled loading-text="Searching...">Search</x-jds::button>
</form>

<script>
    const form = document.getElementById('search-form');
    const input = document.getElementById('search-products');
    const submit = document.getElementById('search-submit');
    const minLength = input.minLength;

    input.addEventListener('input', () => {
        const tooShort = input.value.length < minLength;
        input.setAttribute('aria-invalid', String(input.value !== '' && tooShort));
        submit.disabled = tooShort;
    });

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        if (submit.disabled || submit.isPending) return;
        const query = new FormData(form).get('search');
        submit.isPending = true;

        setTimeout(() => {
            console.log('Search submitted:', query);
            form.reset();
            input.removeAttribute('aria-invalid');
            submit.disabled = true;
            submit.isPending = false;
        }, 1500);
    });
</script>
