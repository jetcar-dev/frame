<x-jds::number-field name="width" default-value="1024" min-value="0" data-custom="foo" style="width: min(100%, 16rem);">
    <x-jds::label>Width</x-jds::label>
    <x-jds::number-field.group>
        <x-jds::number-field.decrement-button />
        <x-jds::number-field.input style="width: 120px;" />
        <x-jds::number-field.increment-button />
    </x-jds::number-field.group>
</x-jds::number-field>
