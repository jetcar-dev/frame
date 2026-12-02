<div style="display: flex; flex-direction: column; gap: 1rem; width: min(100%, 16rem);">
    <x-jds::number-field id="controlled-width" name="width" value="1024" min-value="0">
        <x-jds::label>Width</x-jds::label>
        <x-jds::number-field.group>
            <x-jds::number-field.decrement-button />
            <x-jds::number-field.input style="width: 120px;" />
            <x-jds::number-field.increment-button />
        </x-jds::number-field.group>
        <x-jds::description id="current-width">Current value: 1024</x-jds::description>
    </x-jds::number-field>
    <div style="display: flex; gap: .5rem; flex-wrap: wrap;">
        <x-jds::button id="reset-width" variant="tertiary">Reset to 0</x-jds::button>
        <x-jds::button id="set-width" variant="tertiary">Set to 2048</x-jds::button>
    </div>
</div>

<script>
    const input = document.getElementById('controlled-width');
    const field = input.closest('[data-slot="number-field"]');
    const description = document.getElementById('current-width');

    field.addEventListener('change', () => {
        description.textContent = 'Current value: ' + (field.value ?? '');
    });

    document.getElementById('reset-width').onclick = () => { field.value = 0; };
    document.getElementById('set-width').onclick = () => { field.value = 2048; };
</script>
