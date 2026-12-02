<div style="display: flex; flex-direction: column; gap: 1rem; width: min(100%, 16rem);">
    <x-jds::time-field locale="en-US" name="time" is-required is-invalid>
        <x-jds::label>Time</x-jds::label>
        <x-jds::time-field.group>
            <x-jds::time-field.input />
        </x-jds::time-field.group>
        <x-jds::field-error>Please enter a valid time</x-jds::field-error>
    </x-jds::time-field>

    <x-jds::time-field locale="en-US" name="invalid-time" is-invalid>
        <x-jds::label>Time</x-jds::label>
        <x-jds::time-field.group>
            <x-jds::time-field.input />
        </x-jds::time-field.group>
        <x-jds::field-error>Time must be within business hours</x-jds::field-error>
    </x-jds::time-field>
</div>
