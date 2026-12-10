<div style="display: flex; flex-wrap: wrap; align-items: center; gap: 8px;">
    <x-jds::trend-chip>
        <x-slot:prefix>+$</x-slot:prefix>
        1,234
    </x-jds::trend-chip>
    <x-jds::trend-chip trend="down">
        -5.9%
        <x-slot:suffix>지난달 대비</x-slot:suffix>
    </x-jds::trend-chip>
    <x-jds::trend-chip>
        <x-slot:prefix>+</x-slot:prefix>
        3.3%
        <x-slot:suffix>MoM</x-slot:suffix>
    </x-jds::trend-chip>
</div>
