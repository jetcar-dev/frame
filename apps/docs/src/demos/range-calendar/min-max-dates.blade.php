<div style="display:grid; justify-items:center; gap:1rem;">
    <x-jds::range-calendar aria-label="Trip dates" locale="en-US" :min-value="now()->toDateString()" :max-value="now()->addMonthsNoOverflow(3)->toDateString()">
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
    <x-jds::description style="text-align:center;">Select dates between today and {{ now()->addMonthsNoOverflow(3)->toDateString() }}</x-jds::description> </div>
