<x-jds::combo-box style="width: min(100%, 16rem);" id="filtered-animal" data-manual-filter>
    <x-jds::label>Animal (custom filter)</x-jds::label>
    <x-jds::combo-box.input-group>
        <x-jds::input placeholder="Search animals..." />
        <x-jds::combo-box.trigger />
    </x-jds::combo-box.input-group>
    <x-jds::combo-box.popover>
        <x-jds::list-box id="filtered-animal-results">
            @foreach (['cat' => 'Cat', 'dog' => 'Dog', 'bird' => 'Bird', 'fish' => 'Fish', 'hamster' => 'Hamster'] as $key => $name)
                <x-jds::list-box.item :value="$key" :text-value="$name">
                    {{ $name }}
                    <x-jds::list-box.item-indicator />
                </x-jds::list-box.item>
            @endforeach
        </x-jds::list-box>
    </x-jds::combo-box.popover>
</x-jds::combo-box>

<script>
    const combo = document.getElementById('filtered-animal');
    const list = document.getElementById('filtered-animal-results');
    const options = Array.from(list.children);

    combo.oninput = () => {
        const query = combo.inputValue.toLowerCase();
        list.replaceChildren(...options.filter(option => option.dataset.textValue.toLowerCase().includes(query)));
    };
</script>
