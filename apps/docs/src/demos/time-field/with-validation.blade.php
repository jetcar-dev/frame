<x-jds::time-field locale="en-US" name="time" style="width: min(100%, 16rem);" min-value="09:00" max-value="17:00" validation-behavior="aria">
    <x-jds::label>Time</x-jds::label>
    <x-jds::time-field.group>
        <x-jds::time-field.input />
    </x-jds::time-field.group>
    <x-jds::description>Enter a time between 9:00 AM and 5:00 PM</x-jds::description>
    <x-jds::field-error>Time must be between 9:00 AM and 5:00 PM</x-jds::field-error>
</x-jds::time-field>
