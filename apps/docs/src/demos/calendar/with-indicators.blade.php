@php
    $events = [];
    foreach ([3, 7, 12, 15, 21, 28] as $day) {
        $events[date('Y-m-').sprintf('%02d', $day)] = 'Event scheduled';
    }
@endphp

<x-jds::calendar locale="en-US" aria-label="Event date" :indicators="$events">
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
