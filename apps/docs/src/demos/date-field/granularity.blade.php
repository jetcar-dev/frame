<div style="display: flex; flex-wrap: wrap; align-items: flex-start; gap: 1rem;">
    <x-jds::date-field locale="en-US" name="granularity-date" id="granularity-date" default-value="2025-02-03" style="width: min(100%, 16rem);">
        <x-jds::label>Appointment Date</x-jds::label>
        <x-jds::date-field.group>
            <x-jds::date-field.input />
        </x-jds::date-field.group>
    </x-jds::date-field>
    <div style="display: grid; gap: .25rem;">
        <div style="display: flex; align-items: center; gap: .5rem;">
            <x-jds::label for="date-granularity">Granularity</x-jds::label>
            <svg class="date-granularity-info" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.25" aria-hidden="true">
                <title>The smallest unit displayed</title>
                <circle cx="8" cy="8" r="6" />
                <path stroke-linecap="round" d="M6.5 6.25a1.5 1.5 0 1 1 2.72.87C8.8 7.7 8 7.9 8 8.75m0 1.75v.1" />
            </svg>
        </div>
        <select id="date-granularity" class="date-granularity-select">
            <option value="day">Day</option>
            <option value="hour">Hour</option>
            <option value="minute">Minute</option>
            <option value="second">Second</option>
        </select>
    </div>
</div>

<script>
    const date = document.getElementById('granularity-date');
    let showSampleTime = true;

    document.getElementById('date-granularity').onchange = (event) => {
        const granularity = event.target.value;
        date.dataset.granularity = granularity;
        if (granularity !== 'day' && showSampleTime) {
            showSampleTime = false;
            requestAnimationFrame(() => {
                if (date.value) date.value = date.value.slice(0, 10) + 'T08:45:00';
            });
        }
    };
</script>
<style>
    .date-granularity-select {
        box-sizing: border-box;
        width: 110px;
        height: 36px;
        padding-inline: 12px 8px;
        border: 0;
        border-radius: 12px;
        color: var(--jds-default-foreground);
        background: var(--jds-default);
        font: inherit;
        font-size: .875rem;
    }
    .date-granularity-select:hover { background: var(--jds-default-hover); }
    .date-granularity-info { color: var(--jds-muted); vertical-align: middle; }
</style>
