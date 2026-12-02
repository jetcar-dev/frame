<div style="display: grid; justify-items: center; gap: 1rem;">
    <x-jds::range-calendar aria-label="Trip dates" locale="en-US" id="invalid-trip-calendar" first-day-of-week="mon" is-invalid :default-value="['start' => now()->addDays(6)->toDateString(), 'end' => now()->addDays(14)->toDateString()]" aria-describedby="invalid-range-message">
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
    <x-jds::field-error id="invalid-range-message">Maximum stay duration is 1 week</x-jds::field-error>
    <x-jds::description id="valid-range-message" hidden>Select a stay of up to 7 days</x-jds::description>
</div>

<script>
    const calendar = document.getElementById('invalid-trip-calendar');
    const error = document.getElementById('invalid-range-message');
    const description = document.getElementById('valid-range-message');

    calendar.addEventListener('change', ({detail: range}) => {
        const invalid = range !== null && Date.parse(range.end) - Date.parse(range.start) > 7 * 86_400_000;
        if (invalid) calendar.dataset.invalid = 'true';
        else delete calendar.dataset.invalid;

        error.hidden = !invalid;
        description.hidden = invalid;
        calendar.setAttribute('aria-describedby', invalid ? error.id : description.id);
    });
</script>
