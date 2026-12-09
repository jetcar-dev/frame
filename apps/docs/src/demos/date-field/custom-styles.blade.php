<style>
    .due-date .jds-date-input-group {
        border: 1px solid color-mix(in oklab, var(--jds-border) 80%, transparent);
        border-radius: 12px;
        background-color: var(--jds-default);
        box-shadow: var(--shadow-sm);
    }
</style>

<x-jds::date-field locale="en-US" name="due-date" class="due-date" style="width: min(100%, 16rem);">
    <x-jds::label>Due date</x-jds::label>
    <x-jds::date-field.group variant="secondary">
        <x-jds::date-field.input />
    </x-jds::date-field.group>
</x-jds::date-field>
