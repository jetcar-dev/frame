<form id="booking-range-form" style="display: grid; justify-items: center; gap: 1rem;">
    <x-jds::range-calendar aria-label="Booking range" locale="en-US" name="booking" :min-value="now()->toDateString()"
        :unavailable-weekdays="['sat', 'sun']">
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
    <div style="display:flex; flex-wrap:wrap; justify-content:center; gap:16px; color:var(--jds-muted); font-size:.75rem;">
        <span><span class="booking-dot" style="background:var(--jds-muted);" aria-hidden="true"></span> Blocked dates</span>
        <span><span class="booking-dot" style="background:var(--jds-default);" aria-hidden="true"></span> Weekend/Unavailable</span>
    </div>
    <div id="booking-range-action" hidden>
        <x-jds::button type="submit" size="sm" id="booking-range-submit">Book dates</x-jds::button>
    </div>
    <x-jds::description id="booking-range-output" aria-live="polite"></x-jds::description>
</form>

<style>
    .booking-dot { display:inline-block; width:8px; height:8px; border-radius:50%; }
    #booking-range-output:empty { display:none; }
</style>

<script>
    const bookingForm = document.getElementById('booking-range-form');
    const bookingOutput = document.getElementById('booking-range-output');
    const calendar = bookingForm.querySelector('[data-slot="range-calendar"]');
    const action = document.getElementById('booking-range-action');
    const submit = document.getElementById('booking-range-submit');

    calendar.isDateUnavailable = date => [5, 6, 12, 13, 14, 20].includes(Number(date.slice(-2)));
    calendar.addEventListener('change', ({detail: range}) => {
        action.hidden = range === null;
        if (range) submit.textContent = 'Book ' + range.start + ' → ' + range.end;
        bookingOutput.textContent = '';
    });
    bookingForm.addEventListener('reset', () => {
        action.hidden = true;
        bookingOutput.textContent = '';
    });

    bookingForm.addEventListener('submit', event => {
        event.preventDefault();
        const dates = new FormData(bookingForm);
        const start = dates.get('booking[start]');
        const end = dates.get('booking[end]');

        bookingOutput.textContent = start && end ? start + ' – ' + end : 'Choose both dates.';
    });
</script>
