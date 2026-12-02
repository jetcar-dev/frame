<div style="display: flex; flex-direction: column; gap: 1rem; width: min(100%, 16rem);">
    <x-jds::number-field name="currency-eur" default-value="99" min-value="0" locale="en-US" :format-options="['style' => 'currency', 'currency' => 'EUR', 'currencySign' => 'accounting']">
        <x-jds::label>Currency (EUR - Accounting)</x-jds::label>
        <x-jds::number-field.group>
            <x-jds::number-field.decrement-button />
            <x-jds::number-field.input style="width: 120px;" />
            <x-jds::number-field.increment-button />
        </x-jds::number-field.group>
        <x-jds::description>Accounting format with EUR currency</x-jds::description>
    </x-jds::number-field>

    <x-jds::number-field name="currency-usd" default-value="99.99" min-value="0" locale="en-US" :format-options="['style' => 'currency', 'currency' => 'USD']">
        <x-jds::label>Currency (USD)</x-jds::label>
        <x-jds::number-field.group>
            <x-jds::number-field.decrement-button />
            <x-jds::number-field.input style="width: 120px;" />
            <x-jds::number-field.increment-button />
        </x-jds::number-field.group>
        <x-jds::description>Standard USD currency format</x-jds::description>
    </x-jds::number-field>

    <x-jds::number-field name="percentage" default-value="0.5" min-value="0" locale="en-US" :format-options="['style' => 'percent']" max-value="1" step="0.01">
        <x-jds::label>Percentage</x-jds::label>
        <x-jds::number-field.group>
            <x-jds::number-field.decrement-button />
            <x-jds::number-field.input style="width: 120px;" />
            <x-jds::number-field.increment-button />
        </x-jds::number-field.group>
        <x-jds::description>Percentage format (0-1, where 0.5 = 50%)</x-jds::description>
    </x-jds::number-field>

    <x-jds::number-field name="decimal" default-value="1234.56" min-value="0" locale="en-US" :format-options="['style' => 'decimal', 'minimumFractionDigits' => 2, 'maximumFractionDigits' => 2]">
        <x-jds::label>Decimal (2 decimal places)</x-jds::label>
        <x-jds::number-field.group>
            <x-jds::number-field.decrement-button />
            <x-jds::number-field.input style="width: 120px;" />
            <x-jds::number-field.increment-button />
        </x-jds::number-field.group>
        <x-jds::description>Decimal format with 2 decimal places</x-jds::description>
    </x-jds::number-field>

    <x-jds::number-field name="unit" default-value="1000" min-value="0" locale="en-US" :format-options="['style' => 'unit', 'unit' => 'kilogram', 'unitDisplay' => 'short']">
        <x-jds::label>Unit (Kilograms)</x-jds::label>
        <x-jds::number-field.group>
            <x-jds::number-field.decrement-button />
            <x-jds::number-field.input style="width: 120px;" />
            <x-jds::number-field.increment-button />
        </x-jds::number-field.group>
        <x-jds::description>Unit format with kilograms</x-jds::description>
    </x-jds::number-field>
</div>
