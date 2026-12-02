<x-jds::date-picker locale="en-US" name="date" style="width: min(100%, 18rem);">
    <x-jds::label>Date</x-jds::label>
    <x-jds::date-field.group full-width>
        <x-jds::date-field.input />
        <x-jds::date-field.suffix>
            <x-jds::date-picker.trigger>
                <x-jds::date-picker.trigger-indicator>
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                        <path d="m4 6 4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </x-jds::date-picker.trigger-indicator>
            </x-jds::date-picker.trigger>
        </x-jds::date-field.suffix>
    </x-jds::date-field.group>
    <x-jds::description>Replace the calendar icon with custom content.</x-jds::description>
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
