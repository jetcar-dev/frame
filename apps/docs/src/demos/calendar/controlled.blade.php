<div style="display: flex; flex-direction: column; align-items: center; gap: 1rem; width: min(100%, 17.75rem);">
    <x-jds::button-group aria-label="Date shortcuts" full-width size="sm" variant="tertiary">
        <x-jds::button id="calendar-shortcut-today">Today</x-jds::button>
        <x-jds::button id="calendar-shortcut-week">Week</x-jds::button>
        <x-jds::button id="calendar-shortcut-month">Month</x-jds::button>
    </x-jds::button-group>
    <x-jds::calendar locale="en-US" aria-label="Event date" id="controlled-calendar" focused-value="2025-12-25">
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
    <x-jds::description id="controlled-calendar-date">Selected date: (none)</x-jds::description>
    <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: .5rem;">
        <x-jds::button id="calendar-select-today" size="sm" variant="secondary">Set Today</x-jds::button>
        <x-jds::button id="calendar-select-christmas" size="sm" variant="secondary">Set Christmas</x-jds::button>
        <x-jds::button id="calendar-clear" size="sm" variant="tertiary">Clear</x-jds::button>
    </div>
</div>

<script>
    const calendar = document.getElementById('controlled-calendar');
    const selected = document.getElementById('controlled-calendar-date');
    const selectToday = () => { calendar.value = new Date().toLocaleDateString('sv-SE'); };

    calendar.addEventListener('change', () => {
        selected.textContent = 'Selected date: ' + (calendar.value ?? '(none)');
    });

    document.getElementById('calendar-shortcut-today').onclick = selectToday;
    document.getElementById('calendar-select-today').onclick = selectToday;
    document.getElementById('calendar-shortcut-week').onclick = () => {
        const day = new Date();
        day.setDate(day.getDate() - day.getDay());
        calendar.value = day.toLocaleDateString('sv-SE');
    };
    document.getElementById('calendar-shortcut-month').onclick = () => {
        const day = new Date();
        day.setDate(1);
        calendar.value = day.toLocaleDateString('sv-SE');
    };
    document.getElementById('calendar-select-christmas').onclick = () => { calendar.value = '2025-12-25'; };
    document.getElementById('calendar-clear').onclick = () => { calendar.value = null; };
</script>
