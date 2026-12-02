@php
    $today = new DateTimeImmutable('today');
    $targetMonth = $today->modify('first day of this month')->modify('+3 months');
    $lastDay = min((int) $today->format('j'), (int) $targetMonth->format('t'));
    $lastDate = $targetMonth->setDate((int) $targetMonth->format('Y'), (int) $targetMonth->format('n'), $lastDay)->format('Y-m-d');
@endphp

<div style="display: flex; flex-direction: column; align-items: center; gap: 1rem; max-width: 100%;">
    <x-jds::calendar locale="en-US" aria-label="Appointment date" min-value="{{ $today->format('Y-m-d') }}" max-value="{{ $lastDate }}">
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
    <x-jds::description>Select a date between today and {{ $lastDate }}</x-jds::description>
</div>
