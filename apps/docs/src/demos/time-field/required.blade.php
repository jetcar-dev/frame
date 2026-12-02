<div style="display: flex; flex-direction: column; gap: 1rem; width: min(100%, 16rem);">
    <x-jds::time-field locale="en-US" name="time" is-required>
        <x-jds::label>Time</x-jds::label>
        <x-jds::time-field.group>
            <x-jds::time-field.input />
        </x-jds::time-field.group>
    </x-jds::time-field>

    <x-jds::time-field locale="en-US" name="appointment-time" is-required>
        <x-jds::label>Appointment time</x-jds::label>
        <x-jds::time-field.group>
            <x-jds::time-field.input />
        </x-jds::time-field.group>
        <x-jds::description>Required field</x-jds::description>
    </x-jds::time-field>
</div>
