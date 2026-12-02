<div style="display: grid; gap: 1rem; width: min(100%, 18rem);">
    <x-jds::date-picker locale="en-US" name="date" id="controlled-picker" :default-value="now()->toDateString()">
        <x-jds::label>Date</x-jds::label>
        <x-jds::date-field.group full-width>
            <x-jds::date-field.input />
            <x-jds::date-field.suffix>
                <x-jds::date-picker.trigger>
                    <x-jds::date-picker.trigger-indicator />
                </x-jds::date-picker.trigger>
            </x-jds::date-field.suffix>
        </x-jds::date-field.group>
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
    <x-jds::description id="picker-value">Current value: {{ now()->toDateString() }}</x-jds::description>
    <div style="display: flex; flex-wrap: wrap; gap: .5rem;">
        <x-jds::button id="picker-today" variant="tertiary">Set today</x-jds::button>
        <x-jds::button id="picker-clear" variant="tertiary">Clear</x-jds::button>
    </div>
</div>

<script>
    const picker = document.getElementById('controlled-picker');
    const output = document.getElementById('picker-value');

    document.getElementById('picker-today').onclick = () => {
        const today = new Date();
        picker.value = [today.getFullYear(), today.getMonth() + 1, today.getDate()]
            .map(part => String(part).padStart(2, '0')).join('-');
    };
    document.getElementById('picker-clear').onclick = () => { picker.value = null; };
    picker.addEventListener('change', () => {
        output.textContent = 'Current value: ' + (picker.value ?? '(empty)');
    });
</script>
