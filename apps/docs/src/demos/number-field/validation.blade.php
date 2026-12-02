<div style="display: flex; flex-direction: column; gap: 1rem; width: min(100%, 16rem);">
    <x-jds::number-field name="quantity" is-invalid is-required min-value="0" value="-5">
        <x-jds::label>Quantity</x-jds::label>
        <x-jds::number-field.group>
            <x-jds::number-field.decrement-button />
            <x-jds::number-field.input style="width: 120px;" />
            <x-jds::number-field.increment-button />
        </x-jds::number-field.group>
        <x-jds::field-error>Quantity must be greater than or equal to 0</x-jds::field-error>
    </x-jds::number-field>

    <x-jds::number-field name="percentage" min-value="0" max-value="1" step="0.1" locale="en-US" :format-options="['style' => 'percent']" is-invalid value="1.5">
        <x-jds::label>Percentage</x-jds::label>
        <x-jds::number-field.group>
            <x-jds::number-field.decrement-button />
            <x-jds::number-field.input style="width: 120px;" />
            <x-jds::number-field.increment-button />
        </x-jds::number-field.group>
        <x-jds::field-error>Percentage must be between 0 and 100</x-jds::field-error>
    </x-jds::number-field>
</div>
