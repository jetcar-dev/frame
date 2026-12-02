<x-jds::range-calendar aria-label="Trip dates" locale="en-US" :visible-duration="['months' => 2]" style="width: 100%; max-width: none; overflow-x: auto;">
    <div style="display: flex; width: max-content; margin-inline: auto; gap: 2rem;">
        <div style="width: 16rem;">
            <x-jds::range-calendar.header>
                <x-jds::range-calendar.nav-button slot="previous" />
                <x-jds::range-calendar.heading style="flex: none;" />
                <span aria-hidden="true" style="width: 1.5rem;"></span>
            </x-jds::range-calendar.header>
            <x-jds::range-calendar.grid>
                <x-jds::range-calendar.grid-header>
                    <x-jds::range-calendar.header-cell />
                </x-jds::range-calendar.grid-header>
                <x-jds::range-calendar.grid-body>
                    <x-jds::range-calendar.cell />
                </x-jds::range-calendar.grid-body>
            </x-jds::range-calendar.grid>
        </div>
        <div style="width: 16rem;">
            <x-jds::range-calendar.header>
                <span aria-hidden="true" style="width: 1.5rem;"></span>
                <x-jds::range-calendar.heading style="flex: none;" :offset="1" />
                <x-jds::range-calendar.nav-button slot="next" />
            </x-jds::range-calendar.header>
            <x-jds::range-calendar.grid :offset="1">
                <x-jds::range-calendar.grid-header>
                    <x-jds::range-calendar.header-cell />
                </x-jds::range-calendar.grid-header>
                <x-jds::range-calendar.grid-body>
                    <x-jds::range-calendar.cell />
                </x-jds::range-calendar.grid-body>
            </x-jds::range-calendar.grid>
        </div>
    </div>
</x-jds::range-calendar>
