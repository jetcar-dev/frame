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
        <x-jds::label for="calendar-visible-days">Visible days</x-jds::label>
        <select class="calendar-duration" id="calendar-visible-days">
            <option value="1">1 day</option>
            <option value="5" selected>5 days</option>
            <option value="7">7 days</option>
            <option value="8">8 days</option>
            <option value="10">10 days</option>
            <option value="14">14 days</option>
            <option value="21">21 days</option>
        </select>
        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true" style="position: absolute; inset: auto 8px 10px auto; color: var(--jds-muted); pointer-events: none;">
            <path d="m4 6 4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
    </div>
    <x-jds::calendar locale="en-US" aria-label="Day view" id="calendar-day-view" :visible-duration="['days' => 5]">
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
</div>

<script>
    const calendar = document.getElementById('calendar-day-view');
    document.getElementById('calendar-visible-days').onchange = event => {
        calendar.visibleDuration = {days: Number(event.target.value)};
    };
</script>
