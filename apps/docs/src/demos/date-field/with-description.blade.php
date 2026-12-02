<div style="display: flex; flex-direction: column; gap: 1rem;">
    <x-jds::date-field locale="en-US" name="date" style="width: min(100%, 16rem);">
        <x-jds::label>Birth date</x-jds::label>
        <x-jds::date-field.group>
            <x-jds::date-field.input />
        </x-jds::date-field.group>
        <x-jds::description>Enter your date of birth</x-jds::description>
    </x-jds::date-field>
    <x-jds::date-field locale="en-US" name="appointment-date" style="width: min(100%, 16rem);">
        <x-jds::label>Appointment date</x-jds::label>
        <x-jds::date-field.group>
            <x-jds::date-field.input />
        </x-jds::date-field.group>
        <x-jds::description>Enter a date for your appointment</x-jds::description>
    </x-jds::date-field>
</div>
