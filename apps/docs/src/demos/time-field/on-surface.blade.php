<x-jds::surface style="display: flex; flex-direction: column; gap: 1rem; width: min(100%, 24rem); box-sizing: border-box; padding: 1.5rem; border-radius: 1.5rem;">
    <x-jds::time-field locale="en-US" name="time">
        <x-jds::label>Time</x-jds::label>
        <x-jds::time-field.group variant="secondary">
            <x-jds::time-field.input />
        </x-jds::time-field.group>
        <x-jds::description>Enter a time</x-jds::description>
    </x-jds::time-field>
    <x-jds::time-field locale="en-US" name="appointment-time">
        <x-jds::label>Appointment time</x-jds::label>
        <x-jds::time-field.group variant="secondary">
            <x-jds::time-field.prefix>
                <svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" style="color: var(--jds-muted);"><circle cx="8" cy="8" r="5.5" /><path stroke-linecap="round" stroke-linejoin="round" d="M8 4.75V8l2 1.25" /></svg>
            </x-jds::time-field.prefix>
            <x-jds::time-field.input />
        </x-jds::time-field.group>
        <x-jds::description>Enter a time for your appointment</x-jds::description>
    </x-jds::time-field>
</x-jds::surface>
