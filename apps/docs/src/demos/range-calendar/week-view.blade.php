<style>
    .calendar-duration {
        display: block;
        box-sizing: border-box;
        width: 10rem;
        appearance: none;
        height: 2.25rem;
        margin-top: .25rem;
        padding-inline: .75rem 1.75rem;
        border: var(--border-width-field) solid var(--jds-field-border);
        border-radius: var(--jds-field-radius);
        background: var(--jds-field-background);
        color: var(--jds-field-foreground);
        font: inherit;
        font-size: .875rem;
        box-shadow: var(--jds-field-shadow);
    }
</style>

<div style="display: flex; flex-direction: column; align-items: center; gap: 1.5rem; max-width: 100%;">
    <div style="position: relative;">
        <x-jds::label for="range-calendar-visible-weeks">Visible weeks</x-jds::label>
        <select class="calendar-duration" id="range-calendar-visible-weeks">
            <option value="1" selected>1 week</option>
            <option value="2">2 weeks</option>
            <option value="3">3 weeks</option>
            <option value="4">4 weeks</option>
            <option value="5">5 weeks</option>
            <option value="6">6 weeks</option>
            <option value="8">8 weeks</option>
        </select>
        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true" style="position: absolute; inset: auto 8px 10px auto; color: var(--jds-muted); pointer-events: none;">
            <path d="m4 6 4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
    </div>
    <x-jds::range-calendar locale="en-US" aria-label="Trip dates" id="range-calendar-week-view" :visible-duration="['weeks' => 1]">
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
</div>

<script>
    const calendar = document.getElementById('range-calendar-week-view');
    document.getElementById('range-calendar-visible-weeks').onchange = event => {
        calendar.visibleDuration = {weeks: Number(event.target.value)};
    };
</script>
