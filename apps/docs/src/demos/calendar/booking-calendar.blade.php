@php
    $booked = [];
    foreach ([5, 6, 12, 13, 14, 20] as $day) {
        $booked[date('Y-m-').sprintf('%02d', $day)] = 'Has bookings';
    }
@endphp

<div style="display: flex; flex-direction: column; align-items: center; gap: 1rem; max-width: 100%;">
    <x-jds::calendar locale="en-US" aria-label="Booking date" id="booking-calendar" min-value="{{ date('Y-m-d') }}" :unavailable-weekdays="['sat', 'sun']" :unavailable-dates="array_keys($booked)" :indicators="$booked">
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
    <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 1rem;">
        <x-jds::description><span aria-hidden="true" style="display: inline-block; width: .5rem; height: .5rem; border-radius: 50%; background: var(--jds-muted);"></span> Has bookings</x-jds::description>
        <x-jds::description><span aria-hidden="true" style="display: inline-block; width: .5rem; height: .5rem; border-radius: 50%; background: var(--jds-default);"></span> Weekend/Unavailable</x-jds::description>
    </div>
    <div id="booking-action" hidden><x-jds::button size="sm" id="booking-date-button">Book</x-jds::button></div>
</div>

<script>
    const calendar = document.getElementById('booking-calendar');
    const action = document.getElementById('booking-action');
    const button = document.getElementById('booking-date-button');

    calendar.addEventListener('change', () => {
        action.hidden = calendar.value === null;
        button.textContent = 'Book ' + calendar.value;
    });
</script>
