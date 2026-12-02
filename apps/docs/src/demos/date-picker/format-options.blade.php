<div style="display: grid; gap: 1rem; width: min(100%, 22rem);">
    <x-jds::date-picker locale="en-US" name="date" id="format-picker" granularity="minute" hour-cycle="12" default-value="2026-02-03T08:45:00">
        <x-jds::label>Date and time</x-jds::label>
        <x-jds::date-field.group full-width>
            <x-jds::date-field.input />
            <x-jds::date-field.suffix>
                <x-jds::date-picker.trigger>
                    <x-jds::date-picker.trigger-indicator />
                </x-jds::date-picker.trigger>
            </x-jds::date-field.suffix>
        </x-jds::date-field.group>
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
    <div id="date-format" style="display: flex; flex-wrap: wrap; gap: .75rem;">
        <label>Granularity
            <select id="date-granularity">
                <option value="day">Day</option>
                <option value="hour">Hour</option>
                <option value="minute" selected>Minute</option>
                <option value="second">Second</option>
            </select>
        </label>
        <label>Hour cycle
            <select id="date-hour-cycle">
                <option value="12">12-hour</option>
                <option value="24">24-hour</option>
            </select>
        </label>
        <label><input type="checkbox" id="date-leading-zeros"> Leading zeros</label>
    </div>
</div>

<script>
    const picker = document.getElementById('format-picker');
    document.getElementById('date-format').onchange = () => {
        picker.dataset.granularity = document.getElementById('date-granularity').value;
        picker.dataset.hourCycle = document.getElementById('date-hour-cycle').value;
        picker.dataset.leadingZeros = String(document.getElementById('date-leading-zeros').checked);
    };
</script>
