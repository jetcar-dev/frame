<div style="display: flex; flex-direction: column; align-items: center; gap: 1rem; max-width: 100%;">
    <x-jds::calendar locale="en-US" aria-label="Event date" :weeks-in-month="6">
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
    <x-jds::description>Always shows 6 weeks per month to avoid layout shift when navigating</x-jds::description>
</div>
