<div style="display: flex; flex-direction: column; gap: 1rem; width: min(100%, 16rem);">
    <x-jds::number-field is-required name="quantity" min-value="0">
        <x-jds::label>Quantity</x-jds::label>
        <x-jds::number-field.group>
            <x-jds::number-field.decrement-button />
            <x-jds::number-field.input style="width: 120px;" />
            <x-jds::number-field.increment-button />
        </x-jds::number-field.group>
    </x-jds::number-field>

    <x-jds::number-field is-required name="rating" default-value="1" min-value="1" max-value="10">
        <x-jds::label>Rating</x-jds::label>
        <x-jds::number-field.group>
            <x-jds::number-field.decrement-button />
            <x-jds::number-field.input style="width: 120px;" />
            <x-jds::number-field.increment-button />
        </x-jds::number-field.group>
        <x-jds::description>Rate from 1 to 10</x-jds::description>
    </x-jds::number-field>
</div>
