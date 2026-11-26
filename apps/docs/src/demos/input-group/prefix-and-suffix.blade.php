<x-jds::text-field name="price" style="width: min(100%, 17.5rem);" default-value="10">
    <x-jds::label>Set a price</x-jds::label>
    <x-jds::input-group>
        <x-jds::input-group.prefix>$</x-jds::input-group.prefix>
        <x-jds::input-group.input type="number" />
        <x-jds::input-group.suffix>USD</x-jds::input-group.suffix>
    </x-jds::input-group>
    <x-jds::description>What customers would pay</x-jds::description>
</x-jds::text-field>
