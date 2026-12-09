<style>
    .appointment-picker .jds-date-input-group {
        border: 1px solid color-mix(in oklab, var(--jds-border) 80%, transparent);
        border-radius: 12px;
        background: var(--jds-default);
        box-shadow: var(--jds-surface-shadow);
    }
    .appointment-picker .jds-date-picker__trigger { color: var(--jds-muted); }
    .appointment-picker .jds-date-picker__popover {
        border: 1px solid color-mix(in oklab, var(--jds-border) 80%, transparent);
        box-shadow: var(--jds-surface-shadow);
    }
    .appointment-picker .jds-calendar { padding: 8px; border-radius: 16px; background: var(--jds-surface); }
    .appointment-picker .jds-calendar__heading { font-weight: 500; color: var(--jds-foreground); }
    .appointment-picker .jds-calendar__nav-button { color: var(--jds-muted); }
    .appointment-picker .jds-calendar__nav-button:hover { background: var(--jds-default); }
    .appointment-picker .jds-calendar__header-cell { font-size: .75rem; color: var(--jds-muted); }
    .appointment-picker .jds-calendar__cell { border-radius: 8px; }
    .appointment-picker .jds-calendar__cell[data-selected="true"] { background: var(--jds-accent); color: var(--jds-accent-foreground); }
</style>

<x-jds::date-picker locale="en-US" name="event-date" class="appointment-picker" style="width: min(100%, 18rem);">
    <x-jds::label>Event date</x-jds::label>
    <x-jds::date-field.group full-width>
        <x-jds::date-field.input />
        <x-jds::date-field.suffix>
            <x-jds::date-picker.trigger>
                <x-jds::date-picker.trigger-indicator />
            </x-jds::date-picker.trigger>
        </x-jds::date-field.suffix>
    </x-jds::date-field.group>
    <x-jds::date-picker.popover placement="bottom start">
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
