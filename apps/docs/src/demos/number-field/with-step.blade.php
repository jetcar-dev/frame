<div style="display: flex; flex-direction: column; gap: 1rem; width: min(100%, 16rem);">
    <x-jds::number-field name="step1" default-value="0" min-value="0" max-value="100" step="1">
        <x-jds::label>Step: 1</x-jds::label>
        <x-jds::number-field.group>
            <x-jds::number-field.decrement-button />
            <x-jds::number-field.input style="width: 120px;" />
            <x-jds::number-field.increment-button />
        </x-jds::number-field.group>
        <x-jds::description>Increments by 1</x-jds::description>
    </x-jds::number-field>

    <x-jds::number-field name="step5" default-value="0" min-value="0" max-value="100" step="5">
        <x-jds::label>Step: 5</x-jds::label>
        <x-jds::number-field.group>
            <x-jds::number-field.decrement-button />
            <x-jds::number-field.input style="width: 120px;" />
            <x-jds::number-field.increment-button />
        </x-jds::number-field.group>
        <x-jds::description>Increments by 5</x-jds::description>
    </x-jds::number-field>

    <x-jds::number-field name="step10" default-value="0" min-value="0" max-value="100" step="10">
        <x-jds::label>Step: 10</x-jds::label>
        <x-jds::number-field.group>
            <x-jds::number-field.decrement-button />
            <x-jds::number-field.input style="width: 120px;" />
            <x-jds::number-field.increment-button />
        </x-jds::number-field.group>
        <x-jds::description>Increments by 10</x-jds::description>
    </x-jds::number-field>
</div>
