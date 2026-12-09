<form id="appointment-form" style="display: flex; flex-direction: column; gap: 1rem; width: min(100%, 17.5rem);">
    <x-jds::time-field locale="en-US" name="appointment" is-required min-value="09:00" max-value="17:00">
        <x-jds::label>Appointment time</x-jds::label>
        <x-jds::time-field.group>
            <x-jds::time-field.prefix>
                <svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" style="color: var(--jds-muted);"><circle cx="8" cy="8" r="5.5" /><path stroke-linecap="round" stroke-linejoin="round" d="M8 4.75V8l2 1.25" /></svg>
            </x-jds::time-field.prefix>
            <x-jds::time-field.input />
        </x-jds::time-field.group>
        <x-jds::description>Enter a time between 9:00 AM and 5:00 PM</x-jds::description>
        <x-jds::field-error>Time must be between 9:00 AM and 5:00 PM</x-jds::field-error>
    </x-jds::time-field>
    <x-jds::button type="submit" full-width>Submit</x-jds::button>
    <output id="appointment-result" hidden></output>
</form>

<script>
    const form = document.getElementById('appointment-form');
    const result = document.getElementById('appointment-result');

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        result.textContent = 'Appointment time: ' + new FormData(form).get('appointment');
        result.hidden = false;
    });
</script>
