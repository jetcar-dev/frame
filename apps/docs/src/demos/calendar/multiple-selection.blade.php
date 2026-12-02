<div style="display: flex; flex-direction: column; align-items: center; gap: 1rem; max-width: 100%;">
    <x-jds::calendar locale="en-US" aria-label="Event dates" id="multiple-calendar" selection-mode="multiple">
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
    <x-jds::description id="multiple-calendar-dates">Select multiple dates</x-jds::description>
</div>

<script>
    const calendar = document.getElementById('multiple-calendar');
    const selected = document.getElementById('multiple-calendar-dates');

    calendar.addEventListener('change', () => {
        const count = calendar.value.length;
        selected.textContent = count ? count + ' date(s) selected' : 'Select multiple dates';
    });
</script>
