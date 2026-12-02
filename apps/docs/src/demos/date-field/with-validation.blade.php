<x-jds::date-field locale="en-US" name="date" is-required validation-behavior="aria" min-value="{{ date('Y-m-d') }}" style="width: min(100%, 16rem);">
    <x-jds::label>Date</x-jds::label>
    <x-jds::date-field.group>
        <x-jds::date-field.input />
    </x-jds::date-field.group>
    <x-jds::description>Enter a date from today onwards</x-jds::description>
    <x-jds::field-error>Date must be today or in the future</x-jds::field-error>
</x-jds::date-field>
