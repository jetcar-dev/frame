<div style="display: flex; flex-direction: column; gap: 1rem; width: min(100%, 16rem);">
    <x-jds::time-field locale="en-US" id="controlled-time" name="time">
        <x-jds::label>Time</x-jds::label>
        <x-jds::time-field.group>
            <x-jds::time-field.input />
        </x-jds::time-field.group>
        <x-jds::description id="current-time-value">Current value: (empty)</x-jds::description>
    </x-jds::time-field>
    <div style="display: flex; flex-wrap: wrap; gap: .5rem;">
        <x-jds::button id="time-now" variant="tertiary">Set now</x-jds::button>
        <x-jds::button id="time-clear" variant="tertiary">Clear</x-jds::button>
    </div>
</div>

<script>
    const time = document.getElementById('controlled-time');
    const description = document.getElementById('current-time-value');

    document.getElementById('time-now').onclick = () => {
        const now = new Date();
        time.value = [now.getHours(), now.getMinutes(), now.getSeconds()]
            .map(part => String(part).padStart(2, '0')).join(':');
    };
    document.getElementById('time-clear').onclick = () => { time.value = null; };
    time.addEventListener('change', () => {
        description.textContent = 'Current value: ' + (time.value ?? '(empty)');
    });
</script>
