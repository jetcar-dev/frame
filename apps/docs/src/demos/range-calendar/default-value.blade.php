<x-jds::range-calendar aria-label="Trip dates" locale="en-US" :default-value="['start' => '2025-02-03', 'end' => '2025-02-12']">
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
