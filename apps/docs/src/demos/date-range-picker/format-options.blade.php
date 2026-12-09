<div style="display: grid; justify-items: start; gap: 12px; width: min(100%, 25rem);">
    <x-jds::date-range-picker locale="en-US" start-name="startDate" end-name="endDate" id="formatted-trip" granularity="minute" :hour-cycle="12" :should-close-on-select="false"
        :default-value="['start' => '2026-02-03T08:45', 'end' => '2026-02-10T18:45']" style="width: min(100%, 25rem);">
        <x-jds::label>Date range</x-jds::label>
        <x-jds::date-field.group full-width>
            <x-jds::date-field.input-container>
                <x-jds::date-field.input slot="start" />
                <x-jds::date-range-picker.range-separator />
                <x-jds::date-field.input slot="end" />
            </x-jds::date-field.input-container>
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
            <output id="formatted-trip-output" style="display: block; margin-top: 8px; color: var(--jds-muted); font-size: .75rem;"></output>
        </x-jds::date-range-picker.popover>
    </x-jds::date-range-picker>
    <div style="display: flex; flex-wrap: wrap; gap: 12px;">
        <label for="trip-granularity">Granularity
            <select id="trip-granularity">
                <option value="day">Day</option>
                <option value="hour">Hour</option>
                <option value="minute" selected>Minute</option>
                <option value="second">Second</option>
            </select>
        </label>
        <label for="trip-hour-cycle">Hour cycle
            <select id="trip-hour-cycle">
                <option value="12">12-hour</option>
                <option value="24">24-hour</option>
            </select>
        </label>
        <label><input id="trip-leading-zeros" type="checkbox"> Force leading zeros</label>
    </div>
</div>

<script>
    const formattedTrip = document.getElementById('formatted-trip');
    const formattedOutput = document.getElementById('formatted-trip-output');
    function syncFormattedOutput() {
        const range = formattedTrip.value;
        formattedOutput.textContent = range ? range.start + ' – ' + range.end : 'No dates selected';
    }
    document.getElementById('trip-granularity').onchange = (event) => { formattedTrip.dataset.granularity = event.target.value; };
    document.getElementById('trip-hour-cycle').onchange = (event) => { formattedTrip.dataset.hourCycle = event.target.value; };
    document.getElementById('trip-leading-zeros').onchange = (event) => { formattedTrip.dataset.leadingZeros = String(event.target.checked); };
    formattedTrip.addEventListener('change', syncFormattedOutput);
    formattedTrip.addEventListener('openchange', syncFormattedOutput);
</script>
