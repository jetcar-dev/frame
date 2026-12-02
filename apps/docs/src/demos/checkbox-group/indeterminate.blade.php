<div>
    <x-jds::checkbox id="select-all-interests" is-indeterminate>Select all</x-jds::checkbox>
    <x-jds::checkbox-group id="interest-options" name="interests[]" aria-label="Interests" :default-value="['coding']" style="margin-inline-start: 1.5rem;">
        <x-jds::checkbox value="coding">Coding</x-jds::checkbox>
        <x-jds::checkbox value="design">Design</x-jds::checkbox>
        <x-jds::checkbox value="writing">Writing</x-jds::checkbox>
    </x-jds::checkbox-group>
</div>

<script>
    const selectAll = document.getElementById('select-all-interests');
    const interests = document.getElementById('interest-options');
    const allValues = ['coding', 'design', 'writing'];

    selectAll.addEventListener('change', () => {
        interests.value = selectAll.checked ? allValues : [];
    });

    interests.addEventListener('change', () => {
        const count = interests.value.length;

        selectAll.checked = count === allValues.length;
        selectAll.indeterminate = count > 0 && count < allValues.length;
        selectAll.dispatchEvent(new Event('input', {bubbles: true}));
    });
</script>
