<style>
    .custom-calendar {
        box-sizing: border-box;
        padding: .75rem;
        border: 1px solid color-mix(in oklab, var(--jds-border) 80%, transparent);
        border-radius: calc(var(--jds-radius) * 2);
        background: var(--jds-surface);
        box-shadow: 0 0 0 1px color-mix(in oklab, var(--jds-accent) 5%, transparent), var(--shadow-sm);
    }
    [data-jds-theme="dark"] .custom-calendar {
        border-color: color-mix(in oklab, var(--jds-border) 90%, transparent);
        box-shadow: 0 0 0 1px color-mix(in oklab, var(--jds-accent) 10%, transparent), var(--shadow-sm);
    }
</style>

<x-jds::calendar locale="en-US" aria-label="Event date" class="custom-calendar">
    <x-jds::calendar.header>
        <x-jds::calendar.heading />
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
</x-jds::calendar>
