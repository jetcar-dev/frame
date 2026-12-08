<x-jds::cell-select.trigger>
    @if ($label !== null)
        <x-jds::cell-select.label>{{ $label }}</x-jds::cell-select.label>
    @endif
    <x-jds::cell-select.value />
    <x-jds::cell-select.indicator />
</x-jds::cell-select.trigger>
<x-jds::cell-select.popover>
    <x-jds::list-box>
        @foreach ($choices as $choice)
            <x-jds::list-box.item :value="$choice['value']" :text-value="$choice['text']">
                {{ $choice['text'] }}
                <x-jds::list-box.item-indicator />
            </x-jds::list-box.item>
        @endforeach
        {{ $slot }}
    </x-jds::list-box>
</x-jds::cell-select.popover>
