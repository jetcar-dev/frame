<x-jds::calendar locale="en-US" aria-label="Trip dates" :visible-duration="['months' => 2]" style="container-type: normal; width: 100%; max-width: 100%; overflow-x: auto;">
    <div style="display: flex; gap: 2rem; width: max-content; margin-inline: auto;">
        <div style="width: 16rem;">
            <x-jds::calendar.header>
                <x-jds::calendar.nav-button slot="previous" />
                <x-jds::calendar.heading style="flex: none;" />
                <span aria-hidden="true" style="width: 1.5rem;"></span>
            </x-jds::calendar.header>
            <x-jds::calendar.grid>
                <x-jds::calendar.grid-header>
                    <x-jds::calendar.header-cell />
                </x-jds::calendar.grid-header>
                <x-jds::calendar.grid-body>
                    <x-jds::calendar.cell />
                </x-jds::calendar.grid-body>
            </x-jds::calendar.grid>
        </div>
        <div style="width: 16rem;">
            <x-jds::calendar.header>
                <span aria-hidden="true" style="width: 1.5rem;"></span>
                <x-jds::calendar.heading :offset="1" style="flex: none;" />
                <x-jds::calendar.nav-button slot="next" />
            </x-jds::calendar.header>
            <x-jds::calendar.grid :offset="1">
                <x-jds::calendar.grid-header>
                    <x-jds::calendar.header-cell />
                </x-jds::calendar.grid-header>
                <x-jds::calendar.grid-body>
                    <x-jds::calendar.cell />
                </x-jds::calendar.grid-body>
            </x-jds::calendar.grid>
        </div>
    </div>
</x-jds::calendar>
