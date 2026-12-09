<x-jds::date-field locale="en-US" name="date" style="width: min(100%, 16rem);">
    <x-jds::label>Date</x-jds::label>
    <x-jds::date-field.group>
        <x-jds::date-field.prefix>
            <svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" style="color: var(--jds-muted);"><rect x="2.75" y="3.75" width="10.5" height="9.5" rx="2" /><path stroke-linecap="round" d="M5 2.75v2m6-2v2M3 7h10" /></svg>
        </x-jds::date-field.prefix>
        <x-jds::date-field.input />
        <x-jds::date-field.suffix>
            <svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" style="color: var(--jds-muted);"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 6.5 3.5 3.5 3.5-3.5" /></svg>
        </x-jds::date-field.suffix>
    </x-jds::date-field.group>
    <x-jds::description>Enter a date</x-jds::description>
</x-jds::date-field>
