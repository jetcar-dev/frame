<div style="display: flex; flex-direction: column; gap: 1rem; max-width: 100%;">
    <x-jds::number-field name="primary-width" default-value="100" min-value="0" variant="primary">
        <x-jds::label>Primary variant</x-jds::label>
        <x-jds::number-field.group>
            <x-jds::number-field.decrement-button />
            <x-jds::number-field.input style="width: 120px;" />
            <x-jds::number-field.increment-button />
        </x-jds::number-field.group>
    </x-jds::number-field>

    <x-jds::number-field name="secondary-width" default-value="100" min-value="0" variant="secondary">
        <x-jds::label>Secondary variant</x-jds::label>
        <x-jds::number-field.group>
            <x-jds::number-field.decrement-button />
            <x-jds::number-field.input style="width: 120px;" />
            <x-jds::number-field.increment-button />
        </x-jds::number-field.group>
    </x-jds::number-field>
</div>
