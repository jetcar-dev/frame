<x-jds::combo-box style="width: min(100%, 16rem);" :disabled-keys="['cat', 'kangaroo']">
    <x-jds::label>Animal</x-jds::label>
    <x-jds::combo-box.input-group>
        <x-jds::input placeholder="Search animals..." />
        <x-jds::combo-box.trigger />
    </x-jds::combo-box.input-group>
    <x-jds::combo-box.popover>
        <x-jds::list-box>
            @foreach (['dog' => 'Dog', 'cat' => 'Cat', 'bird' => 'Bird', 'kangaroo' => 'Kangaroo', 'elephant' => 'Elephant', 'tiger' => 'Tiger'] as $key => $name)
                <x-jds::list-box.item :value="$key" :text-value="$name">
                    {{ $name }}
                    <x-jds::list-box.item-indicator />
                </x-jds::list-box.item>
            @endforeach
        </x-jds::list-box>
    </x-jds::combo-box.popover>
</x-jds::combo-box>
