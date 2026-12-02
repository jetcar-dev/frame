<div style="display: flex; flex-direction: column; align-items: center; gap: 1rem; max-width: 100%;">
    <x-jds::calendar locale="en-US" aria-label="Event date" is-disabled default-value="{{ date('Y-m-d') }}">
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
    <x-jds::description>Calendar is disabled</x-jds::description>
</div>
