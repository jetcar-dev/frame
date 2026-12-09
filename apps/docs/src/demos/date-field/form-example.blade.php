<form id="appointment-form" style="display: flex; flex-direction: column; gap: 1rem; width: min(100%, 17.5rem);">
    <x-jds::date-field id="appointment-date" locale="en-US" name="appointment" is-required min-value="{{ date('Y-m-d') }}">
        <x-jds::label>Appointment date</x-jds::label>
        <x-jds::date-field.group>
            <x-jds::date-field.prefix>
                <svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" style="color: var(--jds-muted);"><rect x="2.75" y="3.75" width="10.5" height="9.5" rx="2" /><path stroke-linecap="round" d="M5 2.75v2m6-2v2M3 7h10" /></svg>
            </x-jds::date-field.prefix>
            <x-jds::date-field.input />
        </x-jds::date-field.group>
        <x-jds::description>Enter a date from today onwards</x-jds::description>
        <x-jds::field-error />
    </x-jds::date-field>
    <x-jds::button id="appointment-submit" type="submit" is-disabled full-width loading-text="Submitting...">Submit</x-jds::button>
</form>

<script>
    const form = document.getElementById('appointment-form');
    const date = document.getElementById('appointment-date');
    const submit = document.getElementById('appointment-submit');
    const input = form.elements.namedItem('appointment');

    date.addEventListener('change', () => {
        submit.disabled = !input.validity.valid;
    });

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        submit.isPending = true;
        setTimeout(() => {
            date.value = null;
            submit.isPending = false;
        }, 1500);
    });
</script>
