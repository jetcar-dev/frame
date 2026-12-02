<x-jds::calendar locale="en-US" aria-label="Event date">
    <x-jds::calendar.header>
        <x-jds::calendar.heading />
        <x-jds::calendar.nav-button slot="previous">
            <svg aria-hidden="true" width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="m15 7-5 5 5 5" stroke="currentColor" stroke-width="2" /></svg>
        </x-jds::calendar.nav-button>
        <x-jds::calendar.nav-button slot="next">
            <svg aria-hidden="true" width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="m9 7 5 5-5 5" stroke="currentColor" stroke-width="2" /></svg>
        </x-jds::calendar.nav-button>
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
