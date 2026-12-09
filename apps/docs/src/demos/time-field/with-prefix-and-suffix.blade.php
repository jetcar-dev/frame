<x-jds::time-field locale="en-US" name="time" style="width: min(100%, 16rem);">
    <x-jds::label>Time</x-jds::label>
    <x-jds::time-field.group>
        <x-jds::time-field.prefix>
            <svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" style="color: var(--jds-muted);"><circle cx="8" cy="8" r="5.5" /><path stroke-linecap="round" stroke-linejoin="round" d="M8 4.75V8l2 1.25" /></svg>
        </x-jds::time-field.prefix>
        <x-jds::time-field.input />
        <x-jds::time-field.suffix>
            <svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" style="color: var(--jds-muted);"><path stroke-linecap="round" stroke-linejoin="round" d="m4.75 6.5 3.25 3 3.25-3" /></svg>
        </x-jds::time-field.suffix>
    </x-jds::time-field.group>
    <x-jds::description>Enter a time</x-jds::description>
</x-jds::time-field>
