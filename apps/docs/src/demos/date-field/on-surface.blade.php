<x-jds::surface style="display: flex; flex-direction: column; gap: 1rem; width: min(100%, 24rem); box-sizing: border-box; padding: 1.5rem; border-radius: calc(var(--jds-radius) * 3);">
    <x-jds::date-field locale="en-US" name="date" full-width>
        <x-jds::label>Date</x-jds::label>
        <x-jds::date-field.group variant="secondary">
            <x-jds::date-field.input />
        </x-jds::date-field.group>
        <x-jds::description>Enter a date</x-jds::description>
    </x-jds::date-field>
    <x-jds::date-field locale="en-US" name="appointment-date" full-width>
        <x-jds::label>Appointment date</x-jds::label>
        <x-jds::date-field.group variant="secondary">
            <x-jds::date-field.prefix>
                <svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" style="color: var(--jds-muted);"><rect x="2.75" y="3.75" width="10.5" height="9.5" rx="2" /><path stroke-linecap="round" d="M5 2.75v2m6-2v2M3 7h10" /></svg>
            </x-jds::date-field.prefix>
            <x-jds::date-field.input />
        </x-jds::date-field.group>
        <x-jds::description>Enter a date for your appointment</x-jds::description>
    </x-jds::date-field>
</x-jds::surface>
