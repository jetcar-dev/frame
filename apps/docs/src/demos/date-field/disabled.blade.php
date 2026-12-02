<div style="display: flex; flex-direction: column; gap: 1rem;">
    <x-jds::date-field locale="en-US" name="date" is-disabled value="{{ date('Y-m-d') }}" style="width: min(100%, 16rem);">
        <x-jds::label>Date</x-jds::label>
        <x-jds::date-field.group>
            <x-jds::date-field.input />
        </x-jds::date-field.group>
        <x-jds::description>This date field is disabled</x-jds::description>
    </x-jds::date-field>
    <x-jds::date-field locale="en-US" name="date-empty" is-disabled style="width: min(100%, 16rem);">
        <x-jds::label>Date</x-jds::label>
        <x-jds::date-field.group>
            <x-jds::date-field.input />
        </x-jds::date-field.group>
        <x-jds::description>This date field is disabled</x-jds::description>
    </x-jds::date-field>
</div>
