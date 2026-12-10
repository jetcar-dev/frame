<div style="display: grid; gap: 12px;">
    @foreach (['primary', 'secondary', 'tertiary', 'soft'] as $variant)
        <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 8px;">
            <x-jds::trend-chip :variant="$variant">+3.3%</x-jds::trend-chip>
            <x-jds::trend-chip :variant="$variant" trend="down">-2.1%</x-jds::trend-chip>
            <x-jds::trend-chip :variant="$variant" trend="neutral">0.0%</x-jds::trend-chip>
        </div>
    @endforeach
</div>
