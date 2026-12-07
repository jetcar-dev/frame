<x-jds::tag-group id="amenities" selection-mode="multiple" :selected-keys="[]" is-invalid>
    <x-jds::label>Amenities</x-jds::label>
    <x-jds::tag-group.list>
        <x-jds::tag id="laundry">Laundry</x-jds::tag>
        <x-jds::tag id="fitness">Fitness center</x-jds::tag>
        <x-jds::tag id="parking">Parking</x-jds::tag>
        <x-jds::tag id="pool">Swimming pool</x-jds::tag>
        <x-jds::tag id="breakfast">Breakfast</x-jds::tag>
    </x-jds::tag-group.list>
    <x-jds::description id="amenities-description">Select at least one category</x-jds::description>
    <x-jds::error-message id="amenities-error">Please select at least one category</x-jds::error-message>
</x-jds::tag-group>

<script>
    const group = document.getElementById('amenities');
    const grid = group.querySelector('[role="grid"]');
    const description = document.getElementById('amenities-description');
    const error = document.getElementById('amenities-error');
    const prompt = description.textContent.trim();
    const errorMessage = error.textContent.trim();

    group.addEventListener('selectionchange', (event) => {
        group.selectedKeys = event.detail.selectedKeys;
        const invalid = group.selectedKeys.length === 0;
        grid.setAttribute('aria-invalid', String(invalid));
        description.textContent = invalid ? prompt : 'Selected: ' + group.selectedKeys.join(', ');
        error.textContent = invalid ? errorMessage : '';
    });
</script>
