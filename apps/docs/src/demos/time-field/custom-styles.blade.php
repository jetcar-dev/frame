<style>
    .reminder-field { gap: .375rem; width: min(100%, 12rem); }
    .reminder-field .jds-date-input-group {
        padding-inline: .5rem;
        border: 1px solid color-mix(in oklab, var(--jds-border) 80%, transparent);
        background-color: var(--jds-surface);
        box-shadow: 0 0 0 1px color-mix(in oklab, var(--jds-accent) 5%, transparent), var(--shadow-sm);
    }
    .reminder-field .jds-date-input-group:focus-within {
        border-color: color-mix(in oklab, var(--jds-accent) 25%, transparent);
        box-shadow: 0 0 0 2px color-mix(in oklab, var(--jds-accent) 15%, transparent), var(--shadow-sm);
    }
    .reminder-segment { color: var(--jds-foreground); }
</style>

<x-jds::time-field locale="en-US" name="reminder" class="reminder-field">
    <x-jds::label>Reminder time</x-jds::label>
    <x-jds::description>Daily check-in notification.</x-jds::description>
    <x-jds::time-field.group>
        <x-jds::time-field.input>
            <x-jds::time-field.segment class="reminder-segment" />
        </x-jds::time-field.input>
    </x-jds::time-field.group>
</x-jds::time-field>
