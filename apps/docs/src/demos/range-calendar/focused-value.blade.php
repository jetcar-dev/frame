<div style="display:grid; justify-items:center; gap:1rem;">
    <x-jds::range-calendar aria-label="Trip dates" locale="en-US" id="focused-trip-calendar" first-day-of-week="mon" focused-value="2025-06-15">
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
    <x-jds::description id="focused-trip-date" aria-live="polite">Focused: 2025-06-15</x-jds::description>
    <div style="display:flex; flex-wrap:wrap; justify-content:center; gap:8px;">
        <x-jds::button size="sm" variant="secondary" data-trip-date="2025-01-01">Go to Jan</x-jds::button>
        <x-jds::button size="sm" variant="secondary" data-trip-date="2025-06-15">Go to Jun</x-jds::button>
        <x-jds::button size="sm" variant="secondary" data-trip-date="2025-12-25">Go to Christmas</x-jds::button>
    </div>
</div>

<script>
    const calendar = document.getElementById('focused-trip-calendar');
    const output = document.getElementById('focused-trip-date');

    calendar.addEventListener('focuschange', ({detail}) => {
        output.textContent = 'Focused: ' + detail;
    });
    for (const button of document.querySelectorAll('[data-trip-date]')) {
        button.onclick = () => { calendar.focusedValue = button.dataset.tripDate; };
    }
</script>
