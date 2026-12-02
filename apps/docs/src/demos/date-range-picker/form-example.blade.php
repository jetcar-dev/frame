<form id="trip-date-form" style="display: grid; justify-items: start; gap: 12px; width: min(100%, 20rem);">
    <x-jds::date-range-picker locale="en-US" start-name="startDate" end-name="endDate" is-required id="form-trip-dates" style="width: min(100%, 20rem);">
        <x-jds::label>Trip dates</x-jds::label>
        <x-jds::date-field.group full-width>
            <x-jds::date-field.input slot="start" />
            <x-jds::date-range-picker.range-separator />
            <x-jds::date-field.input slot="end" />
            <x-jds::date-field.suffix>
                <x-jds::date-range-picker.trigger>
                    <x-jds::date-range-picker.trigger-indicator />
                </x-jds::date-range-picker.trigger>
            </x-jds::date-field.suffix>
        </x-jds::date-field.group>
        <x-jds::date-range-picker.popover>
            <x-jds::range-calendar aria-label="Trip dates">
                <x-jds::range-calendar.header>
                    <x-jds::range-calendar.year-picker-trigger>
                        <x-jds::range-calendar.year-picker-trigger-heading />
                        <x-jds::range-calendar.year-picker-trigger-indicator />
                    </x-jds::range-calendar.year-picker-trigger>
                    <x-jds::range-calendar.nav-button slot="previous" />
                    <x-jds::range-calendar.nav-button slot="next" />
                </x-jds::range-calendar.header>
                <x-jds::range-calendar.grid>
                    <x-jds::range-calendar.grid-header>
                        <x-jds::range-calendar.header-cell />
                    </x-jds::range-calendar.grid-header>
                    <x-jds::range-calendar.grid-body>
                        <x-jds::range-calendar.cell />
                    </x-jds::range-calendar.grid-body>
                </x-jds::range-calendar.grid>
                <x-jds::range-calendar.year-picker-grid>
                    <x-jds::range-calendar.year-picker-grid-body>
                        <x-jds::range-calendar.year-picker-cell />
                    </x-jds::range-calendar.year-picker-grid-body>
                </x-jds::range-calendar.year-picker-grid>
            </x-jds::range-calendar>
        </x-jds::date-range-picker.popover>
        <x-jds::description>Select your check-in and check-out dates.</x-jds::description>
        <x-jds::field-error />
    </x-jds::date-range-picker>
    <div style="display: flex; gap: 8px;">
        <x-jds::button type="submit" size="sm">Submit</x-jds::button>
        <x-jds::button type="reset" size="sm" variant="secondary">Reset</x-jds::button>
    </div>
    <output id="trip-form-output" aria-live="polite"></output>
</form>

<script>
    const tripForm = document.getElementById('trip-date-form');
    const tripFormOutput = document.getElementById('trip-form-output');
    tripForm.addEventListener('submit', (event) => {
        event.preventDefault();
        const data = new FormData(tripForm);
        tripFormOutput.textContent = data.get('startDate') + ' – ' + data.get('endDate');
    });
    tripForm.addEventListener('reset', () => { tripFormOutput.textContent = ''; });
</script>
