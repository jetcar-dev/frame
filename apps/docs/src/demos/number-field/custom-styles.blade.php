<x-jds::number-field name="guests" default-value="2" min-value="1" variant="secondary" style="width: min(100%, 12rem);">
    <x-jds::label>Guests</x-jds::label>
    <x-jds::number-field.group class="guest-counter">
        <x-jds::number-field.decrement-button />
        <x-jds::number-field.input style="text-align: center;" />
        <x-jds::number-field.increment-button />
    </x-jds::number-field.group>
</x-jds::number-field>

<style>
    .guest-counter { background-color: var(--jds-default); }
    .guest-counter button { color: var(--jds-muted); }
    .guest-counter button:hover { color: var(--jds-foreground); }
</style>
