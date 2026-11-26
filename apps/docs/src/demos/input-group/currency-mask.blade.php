<x-jds::text-field name="amount" style="width: min(100%, 17.5rem);">
    <x-jds::label>금액</x-jds::label>
    <x-jds::input-group>
        <x-jds::input-group.input mask="comma" placeholder="0" />
        <x-jds::input-group.suffix>원</x-jds::input-group.suffix>
    </x-jds::input-group>
</x-jds::text-field>
