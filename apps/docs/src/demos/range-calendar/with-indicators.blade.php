@php
    $today = now();
    $indicators = [];
    foreach ([-1, 0, 1] as $offset) {
        $month = $today->copy()->startOfMonth()->addMonths($offset);
        foreach ([3, 7, 12, 15, 21, 28] as $day) {
            $indicators[$month->copy()->day($day)->toDateString()] = 'Event';
        }
    }
    $indicators[$today->toDateString()] = 'Today';
@endphp

<x-jds::range-calendar aria-label="Trip dates" locale="en-US" :indicators="$indicators">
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
