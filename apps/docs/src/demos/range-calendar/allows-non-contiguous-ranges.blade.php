<div style="display: grid; justify-items: center; gap: 1rem;">
    <x-jds::range-calendar aria-label="Trip dates" locale="en-US" allows-non-contiguous-ranges first-day-of-week="mon"
        :default-value="['start' => now()->addDays(1)->toDateString(), 'end' => now()->addDays(9)->toDateString()]" :unavailable-dates="[now()->addDays(2)->toDateString(), now()->addDays(3)->toDateString(), now()->addDays(4)->toDateString(), now()->addDays(5)->toDateString(), now()->addDays(12)->toDateString(), now()->addDays(13)->toDateString()]">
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
    <x-jds::description style="text-align: center;">Unavailable dates inside the range remain unselected</x-jds::description>
</div>
