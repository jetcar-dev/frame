<style>
    .trip-calendar {
        width: min(100%, 252px);
        border: 1px solid color-mix(in oklab, var(--jds-border) 80%, transparent);
        border-radius: 12px;
        background: var(--jds-surface);
        padding: 12px;
        box-shadow: 0 0 0 1px color-mix(in oklab, var(--jds-success) 10%, transparent), var(--jds-surface-shadow);
    }
    .trip-calendar .jds-range-calendar__header { padding: 0 2px 16px; }
    .trip-calendar .jds-range-calendar__heading { color: var(--jds-foreground); }
    .trip-calendar .jds-range-calendar__nav-button { color: var(--jds-success); border-radius: 6px; }
    .trip-calendar .jds-range-calendar__nav-button:hover { background: var(--jds-success-soft); }
    .trip-calendar .jds-range-calendar__header-cell { padding-bottom: 8px; }
    .trip-calendar .jds-range-calendar__cell-button { border-radius: 6px; }
    .trip-calendar .jds-range-calendar__cell[data-selected="true"] {
        border-radius: 0;
        background: var(--jds-success-soft);
    }
    .trip-calendar .jds-range-calendar__cell[data-outside-month="true"][data-selected="true"] {
        background: color-mix(in oklab, var(--jds-default) 20%, transparent);
    }
    .trip-calendar .jds-range-calendar__cell[data-today="true"] .jds-range-calendar__cell-button {
        color: var(--jds-success-soft-foreground);
        background: var(--jds-success-soft);
    }
    .trip-calendar .jds-range-calendar__cell[data-selection-start="true"] { border-start-start-radius: 6px; border-end-start-radius: 6px; }
    .trip-calendar .jds-range-calendar__cell[data-selection-end="true"] { border-start-end-radius: 6px; border-end-end-radius: 6px; }
    .trip-calendar .jds-range-calendar__cell:is([data-selection-start="true"], [data-selection-end="true"]) .jds-range-calendar__cell-button {
        color: var(--jds-success-foreground);
        background: var(--jds-success);
    }
    .trip-calendar .jds-range-calendar__cell:is([data-selection-start="true"], [data-selection-end="true"]):is(:active, [data-pressed="true"]) .jds-range-calendar__cell-button {
        background: var(--jds-success-hover);
    }
</style>

<x-jds::range-calendar aria-label="Hotel stay" locale="en-US" class="trip-calendar" first-day-of-week="mon"
    :default-value="['start' => '2025-02-08', 'end' => '2025-02-14']">
    <x-jds::range-calendar.header>
        <x-jds::range-calendar.heading />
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
</x-jds::range-calendar>
