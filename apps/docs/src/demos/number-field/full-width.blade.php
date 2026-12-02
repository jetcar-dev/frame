<div style="display: flex; flex-direction: column; gap: 1rem; width: min(100%, 25rem);">
    <x-jds::number-field name="width" default-value="1024" min-value="0" full-width>
        <x-jds::label>Width</x-jds::label>
        <x-jds::number-field.group>
            <x-jds::number-field.decrement-button />
            <x-jds::number-field.input style="width: 100%;" />
            <x-jds::number-field.increment-button />
        </x-jds::number-field.group>
    </x-jds::number-field>
</div>
