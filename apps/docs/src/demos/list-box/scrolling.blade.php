<x-jds::list-box aria-label="Time zones" selection-mode="single"
    style="width: min(100%, 16rem); max-height: 200px; overflow-y: auto;">
    @foreach (['Seoul', 'Tokyo', 'Taipei', 'Bangkok', 'Berlin', 'London', 'Paris', 'Rome', 'Toronto', 'Chicago', 'Los Angeles'] as $city)
        <x-jds::list-box.item :value="$city" :text-value="$city">
            <x-jds::label>{{ $city }}</x-jds::label>
            <x-jds::list-box.item-indicator />
        </x-jds::list-box.item>
    @endforeach
</x-jds::list-box>
