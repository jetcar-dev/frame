<x-jds::combo-box style="width: min(100%, 16rem);" selection-mode="multiple">
    <x-jds::label>Favorite Animals</x-jds::label>
    <x-jds::combo-box.input-group>
        <x-jds::input placeholder="Search animals..." />
        <x-jds::combo-box.trigger />
    </x-jds::combo-box.input-group>
    <x-jds::combo-box.value placeholder="No animals selected" />
    <x-jds::combo-box.popover>
        <x-jds::list-box>
            @foreach (['aardvark' => 'Aardvark', 'cat' => 'Cat', 'dog' => 'Dog', 'kangaroo' => 'Kangaroo', 'panda' => 'Panda', 'snake' => 'Snake'] as $key => $name)
                <x-jds::list-box.item :value="$key" :text-value="$name">
                    {{ $name }}
                    <x-jds::list-box.item-indicator />
                </x-jds::list-box.item>
            @endforeach
        </x-jds::list-box>
    </x-jds::combo-box.popover>
</x-jds::combo-box>
