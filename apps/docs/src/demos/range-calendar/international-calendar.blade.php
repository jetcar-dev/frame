<x-jds::range-calendar aria-label="Trip dates" locale="hi-IN-u-ca-indian">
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
