<div style="display: flex; flex-direction: column; gap: 1rem;">
    <x-jds::date-field locale="en-US" name="date" is-required is-invalid style="width: min(100%, 16rem);">
        <x-jds::label>Date</x-jds::label>
        <x-jds::date-field.group>
            <x-jds::date-field.input />
        </x-jds::date-field.group>
        <x-jds::field-error>Please enter a valid date</x-jds::field-error>
    </x-jds::date-field>
    <x-jds::date-field locale="en-US" name="invalid-date" is-invalid style="width: min(100%, 16rem);">
        <x-jds::label>Date</x-jds::label>
        <x-jds::date-field.group>
            <x-jds::date-field.input />
        </x-jds::date-field.group>
        <x-jds::field-error>Date must be in the future</x-jds::field-error>
    </x-jds::date-field>
</div>
