<div style="display: flex; flex-direction: column; align-items: center; gap: 1rem; max-width: 100%;">
    <x-jds::calendar locale="en-US" aria-label="Event date" id="focused-calendar" focused-value="2025-06-15">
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
    <x-jds::description id="focused-calendar-date">Focused: 2025-06-15</x-jds::description>
    <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: .5rem;">
        <x-jds::button id="calendar-go-jan" size="sm" variant="secondary">Go to Jan</x-jds::button>
        <x-jds::button id="calendar-go-jun" size="sm" variant="secondary">Go to Jun</x-jds::button>
        <x-jds::button id="calendar-go-christmas" size="sm" variant="secondary">Go to Christmas</x-jds::button>
    </div>
</div>

<script>
    const calendar = document.getElementById('focused-calendar');
    const focused = document.getElementById('focused-calendar-date');

    calendar.addEventListener('focuschange', () => {
        focused.textContent = 'Focused: ' + calendar.focusedValue;
    });

    document.getElementById('calendar-go-jan').onclick = () => { calendar.focusedValue = '2025-01-01'; };
    document.getElementById('calendar-go-jun').onclick = () => { calendar.focusedValue = '2025-06-15'; };
    document.getElementById('calendar-go-christmas').onclick = () => { calendar.focusedValue = '2025-12-25'; };
</script>
