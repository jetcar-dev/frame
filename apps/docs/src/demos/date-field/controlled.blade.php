<div style="display: flex; flex-direction: column; gap: 1rem; width: min(100%, 16rem);">
    <x-jds::date-field locale="en-US" name="date" id="controlled-date">
        <x-jds::label>Date</x-jds::label>
        <x-jds::date-field.group>
            <x-jds::date-field.input />
        </x-jds::date-field.group>
        <x-jds::description id="current-date-value">Current value: (empty)</x-jds::description>
    </x-jds::date-field>
    <div style="display: flex; flex-wrap: wrap; gap: .5rem;">
        <x-jds::button id="set-today" variant="tertiary">Set today</x-jds::button>
        <x-jds::button id="clear-date" variant="tertiary">Clear</x-jds::button>
    </div>
</div>

<script>
    const date = document.getElementById('controlled-date');
    const current = document.getElementById('current-date-value');

    document.getElementById('set-today').onclick = () => {
        const now = new Date();
        date.value = [now.getFullYear(), now.getMonth() + 1, now.getDate()]
            .map((part, index) => String(part).padStart(index === 0 ? 4 : 2, '0')).join('-');
    };
    document.getElementById('clear-date').onclick = () => { date.value = null; };
    date.addEventListener('change', () => {
        current.textContent = 'Current value: ' + (date.value ?? '(empty)');
    });
</script>
