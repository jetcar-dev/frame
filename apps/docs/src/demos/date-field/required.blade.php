<div style="display: flex; flex-direction: column; gap: 1rem;">
    <x-jds::date-field locale="en-US" name="date" is-required style="width: min(100%, 16rem);">
        <x-jds::label>Date</x-jds::label>
        <x-jds::date-field.group>
            <x-jds::date-field.input />
        </x-jds::date-field.group>
    </x-jds::date-field>
    <x-jds::date-field locale="en-US" name="start-date" is-required style="width: min(100%, 16rem);">
        <x-jds::label>Start date</x-jds::label>
        <x-jds::date-field.group>
            <x-jds::date-field.input />
        </x-jds::date-field.group>
        <x-jds::description>Required field</x-jds::description>
    </x-jds::date-field>
</div>
