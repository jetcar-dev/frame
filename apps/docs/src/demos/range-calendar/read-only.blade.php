<div style="display:grid; justify-items:center; gap:1rem;">
    <x-jds::range-calendar aria-label="Trip dates" locale="en-US" is-read-only :default-value="['start' => now()->toDateString(), 'end' => now()->addDays(4)->toDateString()]">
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
    <x-jds::description style="text-align:center;">Range calendar is read-only</x-jds::description> </div>
