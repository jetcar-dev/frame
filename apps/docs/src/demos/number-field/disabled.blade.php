<div style="display: flex; flex-direction: column; gap: 1rem; width: min(100%, 16rem);">
    <x-jds::number-field name="width" default-value="1024" min-value="0" is-disabled>
        <x-jds::label>Width</x-jds::label>
        <x-jds::number-field.group>
            <x-jds::number-field.decrement-button />
            <x-jds::number-field.input style="width: 120px;" />
            <x-jds::number-field.increment-button />
        </x-jds::number-field.group>
        <x-jds::description>Enter the width in pixels</x-jds::description>
    </x-jds::number-field>

    <x-jds::number-field name="percentage" min-value="0" max-value="1" step="0.1" locale="en-US" :format-options="['style' => 'percent']" default-value="0.5" is-disabled>
        <x-jds::label>Percentage</x-jds::label>
        <x-jds::number-field.group>
            <x-jds::number-field.decrement-button />
            <x-jds::number-field.input style="width: 120px;" />
            <x-jds::number-field.increment-button />
        </x-jds::number-field.group>
        <x-jds::description>Value must be between 0 and 100</x-jds::description>
    </x-jds::number-field>
</div>
