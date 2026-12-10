<x-jds::inline-select id="placement-selector" aria-label="Placement" default-value="bottom end">
    <x-jds::inline-select.trigger>
        <x-jds::inline-select.value />
        <x-jds::inline-select.indicator />
    </x-jds::inline-select.trigger>
    <x-jds::inline-select.popover style="width:196px;">
        <x-jds::list-box>
            @foreach (['bottom', 'bottom start', 'bottom end', 'top', 'top start', 'top end', 'left', 'left top', 'left bottom', 'right', 'right top', 'right bottom'] as $placement)
                <x-jds::list-box.item :value="$placement">{{ $placement }}{{ $placement === 'bottom end' ? ' (default)' : '' }}<x-jds::list-box.item-indicator /></x-jds::list-box.item>
            @endforeach
        </x-jds::list-box>
    </x-jds::inline-select.popover>
</x-jds::inline-select>

<script>
    const placementSelect = document.getElementById('placement-selector');
    placementSelect.addEventListener('change', () => {
        placementSelect.placement = placementSelect.value;
    });
</script>
