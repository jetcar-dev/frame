<div style="display: grid; justify-items: center; gap: 1rem;">
    <div style="display:flex; flex-wrap:wrap; justify-content:center; gap:4px;">
        <x-jds::button variant="tertiary" data-trip-focus="{{ now()->toDateString() }}">This week</x-jds::button>
        <x-jds::button variant="tertiary" data-trip-focus="{{ now()->next(\Carbon\CarbonInterface::SUNDAY)->toDateString() }}">Next week</x-jds::button>
        <x-jds::button variant="tertiary" data-trip-focus="{{ now()->startOfMonth()->addMonth()->toDateString() }}">Next month</x-jds::button>
    </div>
    <x-jds::range-calendar aria-label="Trip dates" locale="en-US" id="controlled-trip-dates" first-day-of-week="mon" focused-value="2025-12-25">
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
    <x-jds::description id="controlled-trip-output" aria-live="polite">Selected range: (none)</x-jds::description>
    <div style="display:flex; flex-wrap:wrap; justify-content:center; gap:8px;">
        <x-jds::button id="set-trip-week" size="sm" variant="secondary" data-start="{{ now()->toDateString() }}" data-end="{{ now()->addDays(6)->toDateString() }}">Set 1 week</x-jds::button>
        <x-jds::button id="set-trip-holidays" size="sm" variant="secondary" data-start="2025-12-20" data-end="2025-12-31">Set Holidays</x-jds::button>
        <x-jds::button id="clear-trip-dates" size="sm" variant="tertiary">Clear</x-jds::button>
    </div>
</div>

<script>
    const tripDates = document.getElementById('controlled-trip-dates');
    const tripOutput = document.getElementById('controlled-trip-output');

    tripDates.addEventListener('change', () => {
        const range = tripDates.value;
        tripOutput.textContent = 'Selected range: ' + (range ? range.start + ' → ' + range.end : '(none)');
    });
    for (const button of document.querySelectorAll('[data-trip-focus]')) {
        button.onclick = () => { tripDates.focusedValue = button.dataset.tripFocus; };
    }
    for (const button of document.querySelectorAll('#set-trip-week, #set-trip-holidays')) {
        button.onclick = () => {
            const {start, end} = button.dataset;
            tripDates.value = {start, end};
        };
    }
    document.getElementById('clear-trip-dates').onclick = () => { tripDates.value = null; };
</script>
