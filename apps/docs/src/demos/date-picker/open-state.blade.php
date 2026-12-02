<div style="display: grid; gap: 1rem; width: min(100%, 18rem);">
    <x-jds::date-picker locale="en-US" name="date" id="event-picker">
        <x-jds::label>Event date</x-jds::label>
        <x-jds::date-field.group full-width>
            <x-jds::date-field.input />
            <x-jds::date-field.suffix>
                <x-jds::date-picker.trigger>
                    <x-jds::date-picker.trigger-indicator />
                </x-jds::date-picker.trigger>
            </x-jds::date-field.suffix>
        </x-jds::date-field.group>
        <x-jds::description id="picker-state">Calendar is closed</x-jds::description>
        <x-jds::date-picker.popover>
            <x-jds::calendar aria-label="Event date">
                <x-jds::calendar.header>
                    <x-jds::calendar.year-picker-trigger>
                        <x-jds::calendar.year-picker-trigger-heading />
                        <x-jds::calendar.year-picker-trigger-indicator />
                    </x-jds::calendar.year-picker-trigger>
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
                <x-jds::calendar.year-picker-grid>
                    <x-jds::calendar.year-picker-grid-body>
                        <x-jds::calendar.year-picker-cell />
                    </x-jds::calendar.year-picker-grid-body>
                </x-jds::calendar.year-picker-grid>
            </x-jds::calendar>
        </x-jds::date-picker.popover>
    </x-jds::date-picker>
    <x-jds::button id="open-calendar" variant="tertiary">Open calendar</x-jds::button>
</div>

<script>
    const picker = document.getElementById('event-picker');
    document.getElementById('open-calendar').onclick = () => { picker.isOpen = true; };
    picker.addEventListener('openchange', () => {
        document.getElementById('picker-state').textContent = picker.isOpen ? 'Calendar is open' : 'Calendar is closed';
    });
</script>
