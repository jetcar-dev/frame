<x-jds::date-range-picker locale="en-US" start-name="checkin" end-name="checkout" class="trip-range" style="width: min(100%, 20rem);">
    <x-jds::label>Stay dates</x-jds::label>
    <x-jds::date-field.group full-width variant="secondary">
        <x-jds::date-field.input slot="start" />
        <x-jds::date-range-picker.range-separator />
        <x-jds::date-field.input slot="end" />
        <x-jds::date-field.suffix>
            <x-jds::date-range-picker.trigger>
                <x-jds::date-range-picker.trigger-indicator />
            </x-jds::date-range-picker.trigger>
        </x-jds::date-field.suffix>
    </x-jds::date-field.group>
    <x-jds::date-range-picker.popover class="trip-range-panel">
        <x-jds::range-calendar aria-label="Stay dates">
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
</x-jds::date-range-picker>

<style>
    .trip-range .jds-date-input-group {
        border: 1px solid color-mix(in oklab, var(--jds-border) 80%, transparent);
        border-radius: 12px;
        background: var(--jds-default);
        box-shadow: var(--jds-surface-shadow);
    }
    .trip-range :is(.jds-date-range-picker__range-separator, .jds-date-range-picker__trigger) { color: var(--jds-muted); }
    .trip-range-panel {
        border: 1px solid color-mix(in oklab, var(--jds-border) 80%, transparent);
        box-shadow: var(--jds-surface-shadow);
    }
    .trip-range-panel .jds-range-calendar { padding: 8px; border-radius: 16px; background: var(--jds-surface); }
    .trip-range-panel .jds-range-calendar__heading { font-weight: 500; color: var(--jds-foreground); }
    .trip-range-panel .jds-range-calendar__nav-button { color: var(--jds-muted); }
    .trip-range-panel .jds-range-calendar__nav-button:hover { background: var(--jds-default); }
    .trip-range-panel .jds-range-calendar__header-cell { font-size: .75rem; color: var(--jds-muted); }
</style>
