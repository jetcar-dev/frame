<div style="display: flex; flex-direction: column; gap: 1rem;">
    <x-jds::date-field locale="en-US" name="primary-date" style="width: min(100%, 16rem);">
        <x-jds::label>Primary variant</x-jds::label>
        <x-jds::date-field.group variant="primary">
            <x-jds::date-field.input />
        </x-jds::date-field.group>
    </x-jds::date-field>
    <x-jds::date-field locale="en-US" name="secondary-date" style="width: min(100%, 16rem);">
        <x-jds::label>Secondary variant</x-jds::label>
        <x-jds::date-field.group variant="secondary">
            <x-jds::date-field.input />
        </x-jds::date-field.group>
    </x-jds::date-field>
</div>
