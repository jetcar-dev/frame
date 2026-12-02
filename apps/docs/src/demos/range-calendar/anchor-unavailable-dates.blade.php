<div style="display: grid; justify-items: center; gap: 1rem;">
    <x-jds::range-calendar aria-label="Trip dates" locale="en-US" id="limited-trip-dates" :min-value="now()->toDateString()">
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
    <x-jds::description style="text-align: center;">After selecting a start date, only dates within 7 days are available</x-jds::description>
</div>

<script>
    const limitedDates = document.getElementById('limited-trip-dates');

    limitedDates.isDateUnavailable = (date, anchorDate) => {
        if (anchorDate === null) return false;
        return Math.abs(Date.parse(date) - Date.parse(anchorDate)) > 7 * 86_400_000;
    };
</script>
