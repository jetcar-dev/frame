<div style="display: flex; flex-direction: column; gap: 1rem; width: min(100%, 16rem);">
    <x-jds::time-field locale="en-US" name="time" is-disabled default-value="17:06">
        <x-jds::label>Time</x-jds::label>
        <x-jds::time-field.group>
            <x-jds::time-field.input />
        </x-jds::time-field.group>
        <x-jds::description>This time field is disabled</x-jds::description>
    </x-jds::time-field>

    <x-jds::time-field locale="en-US" name="time-empty" is-disabled>
        <x-jds::label>Time</x-jds::label>
        <x-jds::time-field.group>
            <x-jds::time-field.input />
        </x-jds::time-field.group>
        <x-jds::description>This time field is disabled</x-jds::description>
    </x-jds::time-field>
</div>
