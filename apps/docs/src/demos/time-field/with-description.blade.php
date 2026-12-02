<div style="display: flex; flex-direction: column; gap: 1rem; width: min(100%, 16rem);">
    <x-jds::time-field locale="en-US" name="start-time">
        <x-jds::label>Start time</x-jds::label>
        <x-jds::time-field.group>
            <x-jds::time-field.input />
        </x-jds::time-field.group>
        <x-jds::description>Enter the start time</x-jds::description>
    </x-jds::time-field>

    <x-jds::time-field locale="en-US" name="end-time">
        <x-jds::label>End time</x-jds::label>
        <x-jds::time-field.group>
            <x-jds::time-field.input />
        </x-jds::time-field.group>
        <x-jds::description>Enter the end time</x-jds::description>
    </x-jds::time-field>
</div>
