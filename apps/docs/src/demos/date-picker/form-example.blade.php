<form id="appointment-form" style="display: grid; gap: 1rem; width: min(100%, 18rem);">
    <x-jds::date-picker locale="en-US" name="appointment" is-required :min-value="now()->toDateString()">
        <x-jds::label>Appointment date</x-jds::label>
        <x-jds::date-field.group full-width>
            <x-jds::date-field.input />
            <x-jds::date-field.suffix>
                <x-jds::date-picker.trigger>
                    <x-jds::date-picker.trigger-indicator />
                </x-jds::date-picker.trigger>
            </x-jds::date-field.suffix>
        </x-jds::date-field.group>
        <x-jds::description>Choose a valid appointment date.</x-jds::description>
        <x-jds::field-error data-jds-validation-message />
        <x-jds::date-picker.popover>
            <x-jds::calendar aria-label="Event date">
                <x-jds::calendar.header>
                    <x-jds::calendar.year-picker-trigger>
                        <x-jds::calendar.year-picker-trigger-heading />
                        <x-jds::calendar.year-picker-trigger-indicator />
                    </x-jds::calendar.year-picker-trigger>
                    <x-jds::calendar.nav-button slot="previous" />
                    <x-jds::calendar.nav-button slot="next" />
                </x-jds::calendar.header>
                <x-jds::calendar.grid>
                    <x-jds::calendar.grid-header>
                        <x-jds::calendar.header-cell />
                    </x-jds::calendar.grid-header>
                    <x-jds::calendar.grid-body>
                        <x-jds::calendar.cell />
                    </x-jds::calendar.grid-body>
                </x-jds::calendar.grid>
                <x-jds::calendar.year-picker-grid>
                    <x-jds::calendar.year-picker-grid-body>
                        <x-jds::calendar.year-picker-cell />
                    </x-jds::calendar.year-picker-grid-body>
                </x-jds::calendar.year-picker-grid>
            </x-jds::calendar>
        </x-jds::date-picker.popover>
    </x-jds::date-picker>
    <x-jds::button type="submit">Submit</x-jds::button>
    <output id="appointment-result" aria-live="polite"></output>
</form>

<script>
    const form = document.getElementById('appointment-form');
    form.addEventListener('submit', event => {
        event.preventDefault();
        const date = new FormData(form).get('appointment');
        document.getElementById('appointment-result').textContent = 'Submitted: ' + date;
        form.reset();
    });
</script>
