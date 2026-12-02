<div style="display: grid; justify-items: center; gap: 1rem;">
    <x-jds::range-calendar aria-label="Trip dates" locale="en-US" first-day-of-week="mon"
        :default-value="['start' => now()->addDays(6)->toDateString(), 'end' => now()->addDays(9)->toDateString()]"
        :unavailable-dates="array_map(fn ($day) => now()->addDays($day)->toDateString(), [2, 3, 4, 5, 12, 13])">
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
    <x-jds::description style="text-align: center;">Some days are unavailable</x-jds::description>
</div>
