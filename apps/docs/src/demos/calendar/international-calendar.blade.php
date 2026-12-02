<x-jds::calendar locale="hi-IN-u-ca-indian" aria-label="Event date" default-value="2026-11-30">
    <x-jds::calendar.header>
        <x-jds::calendar.year-picker-trigger>
            <x-jds::calendar.year-picker-trigger-heading />
            <x-jds::calendar.year-picker-trigger-indicator />
        </x-jds::calendar.year-picker-trigger>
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
    <x-jds::calendar.year-picker-grid>
        <x-jds::calendar.year-picker-grid-body>
            <x-jds::calendar.year-picker-cell />
        </x-jds::calendar.year-picker-grid-body>
    </x-jds::calendar.year-picker-grid>
</x-jds::calendar>
