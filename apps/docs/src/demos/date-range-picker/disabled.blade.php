<x-jds::date-range-picker locale="en-US" start-name="startDate" end-name="endDate" is-disabled :default-value="['start' => now()->toDateString(), 'end' => now()->addDays(4)->toDateString()]" style="width: min(100%, 20rem);">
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
    <x-jds::description>This date range picker is disabled.</x-jds::description>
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
    <x-jds::description>This date range picker is disabled.</x-jds::description>
</x-jds::date-range-picker>
